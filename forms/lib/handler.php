<?php
/**
 * Receives every website form. Always answers in JSON.
 * "ok": true is sent only after the message is logged AND emailed to the school.
 */
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . '/PHPMailer/Exception.php';
require __DIR__ . '/PHPMailer/PHPMailer.php';
require __DIR__ . '/PHPMailer/SMTP.php';

const MAX_FILE  = 5 * 1024 * 1024;
const MIN_FILL  = 3;             // seconds: faster than this is a robot
const TOKEN_AGE = 12 * 3600;     // a form can stay open for 12 hours
const FILE_TYPES = ['pdf' => ['application/pdf', 'pdf'], 'jpg' => ['image/jpeg', 'jpg'], 'png' => ['image/png', 'png']];

final class FormHandler
{
    private array $env;
    private array $site;

    public function __construct(private string $root)
    {
        ini_set('display_errors', '0');
        $this->env  = self::loadEnv("$root/.env");
        $this->site = json_decode((string)file_get_contents("$root/data/site.json"), true);
        date_default_timezone_set('Africa/Kampala');
    }

    public function run(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        header('X-Robots-Tag: noindex');
        try {
            if (strlen($this->env['APP_SECRET'] ?? '') < 32) throw new RuntimeException('APP_SECRET is missing or too short in .env');
            match ($_SERVER['REQUEST_METHOD'] ?? '') {
                'GET'  => $this->sendToken(),
                'POST' => $this->submit(),
                default => $this->reply(405, ['message' => 'This address only accepts forms.']),
            };
        } catch (Throwable $e) {
            $this->note($e->getMessage());
            $this->reply(500, ['message' => 'We could not send your message.']);
        }
    }

    /* ---------- Security ---------- */

    private function sendToken(): void
    {
        $id = $_COOKIE['hps_form'] ?? '';
        if (!is_string($id) || !preg_match('/^[a-f0-9]{32}$/', $id)) {
            $id = bin2hex(random_bytes(16));
            setcookie('hps_form', $id, ['path' => '/forms/', 'httponly' => true, 'samesite' => 'Strict', 'secure' => $this->isHttps()]);
        }
        $time = time();
        $this->reply(200, ['ok' => true, 'token' => $time . '.' . $this->sign("$id.$time")]);
    }

    private function checkToken(): void
    {
        $id = is_string($_COOKIE['hps_form'] ?? null) ? $_COOKIE['hps_form'] : '';
        $token = is_string($_POST['_token'] ?? null) ? $_POST['_token'] : '';
        [$time, $mac] = array_pad(explode('.', $token, 2), 2, '');
        if ($id === '' || !ctype_digit($time) || !hash_equals($this->sign("$id.$time"), $mac) || time() - (int)$time > TOKEN_AGE) {
            $this->reply(419, ['message' => 'This page has been open for a long time. Please press the button again.', 'refresh' => true]);
        }
        if (time() - (int)$time < MIN_FILL) {
            $this->reply(429, ['message' => 'That was very quick. Please wait a few seconds and press the button again.']);
        }
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        if ($origin !== '' && parse_url($origin, PHP_URL_HOST) !== parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST)) {
            $this->reply(403, ['message' => 'This form can only be sent from the school website.']);
        }
    }

    private function sign(string $s): string { return hash_hmac('sha256', $s, $this->env['APP_SECRET']); }

    private function isHttps(): bool
    {
        return ($_SERVER['HTTPS'] ?? 'off') !== 'off' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    }

    /** Many phones in Uganda share one address, so the limits are generous. */
    private function rateLimit(): void
    {
        $key = substr($this->sign($_SERVER['REMOTE_ADDR'] ?? 'none'), 0, 24); // the address itself is never stored
        $ok = $this->locked('rate.json', function (array $all) use ($key) {
            $now = time();
            foreach ($all as $k => $times) {
                $all[$k] = array_values(array_filter($times, fn($t) => $t > $now - 86400));
                if (!$all[$k]) unset($all[$k]);
            }
            $mine = $all[$key] ?? [];
            $recent = count(array_filter($mine, fn($t) => $t > $now - 600));
            if ($recent >= (int)($this->env['RATE_PER_10_MIN'] ?? 10) || count($mine) >= (int)($this->env['RATE_PER_DAY'] ?? 80)) return [$all, false];
            $all[$key][] = $now;
            return [$all, true];
        });
        if (!$ok) $this->reply(429, ['message' => 'We have received many messages from your connection. Please try again in 10 minutes.']);
    }

    /* ---------- Submit ---------- */

    private function submit(): void
    {
        if (!$_POST && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
            $this->reply(413, ['message' => 'Your files are too large. Each file can be up to 5 MB.']);
        }
        $forms = require "$this->root/forms/schema.php";
        $id = is_string($_POST['_form'] ?? null) ? $_POST['_form'] : '';
        if (!isset($forms[$id])) $this->reply(400, ['message' => 'We do not recognise this form.']);
        $form = $forms[$id];

        $this->checkToken();
        if (($_POST['website'] ?? '') !== '') $this->reply(400, ['message' => 'We could not send your message.']); // honeypot
        $this->rateLimit();

        [$data, $errors] = $this->validate($form);
        [$files, $fileErrors] = $this->checkFiles($form);
        $errors += $fileErrors;
        if ($errors) $this->reply(422, ['message' => 'Please check the form.', 'errors' => $errors]);

        $ref = $this->reference($form['prefix']);
        $saved = $this->storeFiles($files, $ref);
        $this->log($id, $form, $ref, $data, $saved, 'received');

        try {
            $this->mailSchool($form, $ref, $data, $saved);
        } catch (Throwable $e) {
            $this->note("$ref: email to school failed: " . $e->getMessage());
            $this->log($id, $form, $ref, $data, $saved, 'EMAIL FAILED');
            $this->reply(502, ['message' => 'We could not send your message.']);
        }
        $confirmed = false;
        if (!empty($data['email'])) {
            try { $this->mailSender($form, $ref, $data['email']); $confirmed = true; }
            catch (Throwable $e) { $this->note("$ref: confirmation email failed: " . $e->getMessage()); }
        }
        $this->reply(200, ['ok' => true, 'ref' => $ref, 'message' => 'Thank you, we have received your message.', 'next' => $form['next'], 'confirmed' => $confirmed]);
    }

    private function validate(array $form): array
    {
        $data = $errors = [];
        foreach ($form['fields'] as $key => $f) {
            if ($f['type'] === 'file') continue;
            $v = $_POST[$key] ?? '';
            $v = is_string($v) && mb_check_encoding($v, 'UTF-8') ? trim(str_replace("\r\n", "\n", $v)) : '';
            $v = preg_replace($f['type'] === 'textarea' ? '/[^\P{C}\n\t]/u' : '/\p{C}/u', '', $v) ?? '';
            if ($v === '') {
                if (!empty($f['required'])) $errors[$key] = $f['type'] === 'consent' ? 'Please tick this box to continue.' : (in_array($f['type'], ['select', 'radio'], true) ? 'Please choose an answer.' : 'Please fill this in.');
                $data[$key] = '';
                continue;
            }
            if ($f['type'] === 'consent') $v = 'Yes';
            $err = match (true) {
                isset($f['max']) && mb_strlen($v) > $f['max'] => "Please use at most {$f['max']} characters.",
                isset($f['options']) && !in_array($v, $f['options'], true) => 'Please choose one of the answers.',
                $f['type'] === 'email' && !filter_var($v, FILTER_VALIDATE_EMAIL) => 'Please check the email address. It should look like name@example.com.',
                $f['type'] === 'tel' && !(preg_match('/^[+()\d\s-]+$/', $v) && strlen((string)preg_replace('/\D/', '', $v)) >= 9) => 'Please check the phone number. It should have at least 9 digits.',
                $f['type'] === 'date' => $this->dateError($v, $f['rule'] ?? ''),
                default => null,
            };
            if ($err) $errors[$key] = $err;
            $data[$key] = $v;
        }
        if (isset($form['any_of'])) {
            [$keys, $msg] = $form['any_of'];
            if (!array_filter($keys, fn($k) => ($data[$k] ?? '') !== '')) $errors[$keys[0]] = $msg;
        }
        return [$data, $errors];
    }

    private function dateError(string $v, string $rule): ?string
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $v);
        if (!$d || $d->format('Y-m-d') !== $v) return 'Please enter a real date.';
        $today = new DateTimeImmutable('today');
        if ($rule === 'dob' && ($d >= $today || $d < $today->modify('-25 years'))) return 'Please check the date of birth.';
        if ($rule === 'weekday') {
            if ($d < $today) return 'Please choose a date that has not passed.';
            if ($d > $today->modify('+1 year')) return 'Please choose a date within the next year.';
            if ((int)$d->format('N') > 5) return 'Please choose a weekday, Monday to Friday.';
        }
        return null;
    }

    /* ---------- Uploads ---------- */

    private function checkFiles(array $form): array
    {
        $ok = $errors = [];
        foreach ($form['fields'] as $key => $f) {
            if ($f['type'] !== 'file' || !isset($_FILES[$key]) || !is_array($_FILES[$key]['name'])) continue;
            $up = $_FILES[$key];
            $sent = array_filter(array_keys($up['name']), fn($i) => $up['error'][$i] !== UPLOAD_ERR_NO_FILE);
            if (count($sent) > $f['multiple']) { $errors[$key] = "Please choose at most {$f['multiple']} files."; continue; }
            foreach ($sent as $i) {
                if (in_array($up['error'][$i], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $up['size'][$i] > MAX_FILE) { $errors[$key] = 'Each file can be up to 5 MB. Please choose a smaller file.'; continue 2; }
                if ($up['error'][$i] !== UPLOAD_ERR_OK || !is_uploaded_file($up['tmp_name'][$i])) { $errors[$key] = 'The file did not upload. Please try again.'; continue 2; }
                $type = self::fileType($up['tmp_name'][$i]);
                if (!$type) { $errors[$key] = 'Please send PDF, JPG or PNG files only.'; continue 2; }
                $ok[] = ['tmp' => $up['tmp_name'][$i], 'type' => $type];
            }
        }
        return [$ok, $errors];
    }

    /** Looks inside the file. The name and the type claimed by the browser are ignored. */
    private static function fileType(string $path): ?string
    {
        $head = (string)file_get_contents($path, false, null, 0, 8);
        $type = match (true) {
            str_starts_with($head, '%PDF-') => 'pdf',
            str_starts_with($head, "\xFF\xD8\xFF") => 'jpg',
            $head === "\x89PNG\r\n\x1a\n" => 'png',
            default => null,
        };
        if ($type && $type !== 'pdf' && !@getimagesize($path)) return null;
        if ($type && class_exists('finfo') && (new finfo(FILEINFO_MIME_TYPE))->file($path) !== FILE_TYPES[$type][0]) return null;
        return $type;
    }

    private function storeFiles(array $files, string $ref): array
    {
        $dir = $this->storage() . '/uploads';
        if (!is_dir($dir)) mkdir($dir, 0700, true);
        $saved = [];
        foreach ($files as $n => $f) {
            $name = $ref . '-' . ($n + 1) . '-' . bin2hex(random_bytes(6)) . '.' . FILE_TYPES[$f['type']][1];
            if (!move_uploaded_file($f['tmp'], "$dir/$name")) throw new RuntimeException("$ref: could not store upload");
            chmod("$dir/$name", 0600);
            $saved[] = $name;
        }
        return $saved;
    }

    /* ---------- Log ---------- */

    private function storage(): string
    {
        $dir = $this->env['STORAGE_DIR'] ?? '';
        $dir = $dir !== '' ? rtrim($dir, '/') : "$this->root/storage";
        if (!is_dir($dir) && !mkdir($dir, 0700, true)) throw new RuntimeException('Storage folder cannot be created');
        return $dir;
    }

    /** Runs $fn on a JSON file while nobody else can touch it. $fn returns [newData, result]. */
    private function locked(string $file, callable $fn): mixed
    {
        $h = fopen($this->storage() . "/$file", 'c+');
        if (!$h || !flock($h, LOCK_EX)) throw new RuntimeException("Cannot lock $file");
        [$new, $result] = $fn(json_decode((string)stream_get_contents($h), true) ?: []);
        ftruncate($h, 0); rewind($h); fwrite($h, json_encode($new)); fflush($h); flock($h, LOCK_UN); fclose($h);
        return $result;
    }

    private function reference(string $prefix): string
    {
        $key = $prefix . '-' . date('Y');
        $n = $this->locked('counters.json', function (array $c) use ($key) {
            $c[$key] = ($c[$key] ?? 0) + 1;
            return [$c, $c[$key]];
        });
        return sprintf('%s-%04d', $key, $n);
    }

    private function log(string $id, array $form, string $ref, array $data, array $files, string $status): void
    {
        $path = $this->storage() . "/$id.csv";
        $h = fopen($path, 'a');
        if (!$h || !flock($h, LOCK_EX)) throw new RuntimeException("Cannot write $id.csv");
        clearstatcache(true, $path);
        $fields = array_filter($form['fields'], fn($f) => $f['type'] !== 'file');
        if (filesize($path) === 0) {
            fwrite($h, "\xEF\xBB\xBF"); // so that Excel reads accents correctly
            fputcsv($h, array_merge(['Reference', 'Received', 'Status'], array_map(fn($f) => $f['plain'] ?? $f['label'], array_values($fields)), ['Files']), ',', '"', '');
        }
        $row = [$ref, date('Y-m-d H:i'), $status];
        foreach ($fields as $k => $f) {
            $v = $data[$k] ?? '';
            $row[] = preg_match('/^[=+\-@\t]/', $v) ? "'" . $v : $v; // stops Excel running a cell as a formula
        }
        $row[] = implode(' ', $files);
        $written = fputcsv($h, $row, ',', '"', '');
        flock($h, LOCK_UN); fclose($h);
        if (!$written) throw new RuntimeException("Cannot write $id.csv");
        @chmod($path, 0600);
    }

    private function note(string $msg): void
    {
        $line = date('c') . ' ' . $msg . "\n";
        try { $done = @file_put_contents($this->storage() . '/errors.log', $line, FILE_APPEND | LOCK_EX); } catch (Throwable) { $done = false; }
        if (!$done) error_log("hillprep forms: $msg");
    }

    /* ---------- Email ---------- */

    private function mailer(): PHPMailer
    {
        $e = $this->env;
        $m = new PHPMailer(true);
        $m->isSMTP();
        $m->Host = $e['SMTP_HOST'] ?? '';
        $m->Port = (int)($e['SMTP_PORT'] ?? 587);
        $m->SMTPAuth = ($e['SMTP_USER'] ?? '') !== '';
        $m->Username = $e['SMTP_USER'] ?? '';
        $m->Password = $e['SMTP_PASS'] ?? '';
        $secure = strtolower($e['SMTP_SECURE'] ?? 'tls');
        $m->SMTPSecure = ['tls' => PHPMailer::ENCRYPTION_STARTTLS, 'ssl' => PHPMailer::ENCRYPTION_SMTPS][$secure] ?? '';
        $m->SMTPAutoTLS = $secure !== 'none';
        $m->Timeout = 15;
        $m->CharSet = 'UTF-8';
        $m->XMailer = ' ';
        $m->setFrom($e['MAIL_FROM'] ?? $this->site['email'], $this->site['name']);
        return $m;
    }

    private function mailSchool(array $form, string $ref, array $data, array $files): void
    {
        $inbox = $form['inbox'];
        foreach ($form['route'] ?? [] as $field => $map) $inbox = $map[$data[$field]] ?? $inbox;
        $to = trim($this->env["MAIL_TO_$inbox"] ?? '') ?: $this->site['email'];

        $m = $this->mailer();
        foreach (explode(',', $to) as $a) $m->addAddress(trim($a));
        if (!empty($data['email'])) $m->addReplyTo($data['email']);
        $m->Subject = "[$ref] {$form['title']}";
        $lines = ["{$form['title']}", "Reference: $ref", 'Received: ' . date('j F Y, H:i'), ''];
        foreach ($form['fields'] as $k => $f) {
            if ($f['type'] === 'file' || ($data[$k] ?? '') === '') continue;
            $lines[] = ($f['plain'] ?? $f['label']) . ':';
            $lines[] = '  ' . str_replace("\n", "\n  ", $data[$k]);
            $lines[] = '';
        }
        if ($files) {
            $attach = ($this->env['ATTACH_UPLOADS'] ?? 'true') === 'true';
            $lines[] = count($files) . ($attach ? ' file(s) attached.' : ' file(s) stored on the server: ' . implode(', ', $files));
            if ($attach) foreach ($files as $f) $m->addAttachment($this->storage() . "/uploads/$f", $f);
        }
        $m->Body = implode("\n", $lines);
        $m->send();
    }

    /** Never repeats what was typed, so nobody can use the form to send their own words to a stranger. */
    private function mailSender(array $form, string $ref, string $email): void
    {
        $s = $this->site;
        $m = $this->mailer();
        $m->addAddress($email);
        $m->addReplyTo($s['email'], $s['name']);
        $m->Subject = "We have received your message ($ref)";
        $m->Body = "Hello,\n\nThank you for contacting {$s['name']}. We have received your {$this->lower($form['title'])}.\n\n"
            . "Your reference number is $ref.\n\nWhat happens next:\n- " . implode("\n- ", $form['next']) . "\n\n"
            . "If you need us sooner, call " . implode(' or ', $s['phones']) . ".\n\n{$s['name']}\n{$s['motto']}\n{$s['address']}\n\n"
            . "If you did not send this message, you can ignore this email.\n";
        $m->send();
    }

    private function lower(string $s): string { return mb_strtolower(mb_substr($s, 0, 1)) . mb_substr($s, 1); }

    /* ---------- Helpers ---------- */

    private function reply(int $code, array $body): never
    {
        http_response_code($code);
        echo json_encode($body + ['ok' => false], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function loadEnv(string $path): array
    {
        $env = [];
        foreach (is_file($path) ? file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [] as $line) {
            if (preg_match('/^\s*([A-Z0-9_]+)\s*=\s*(.*?)\s*$/', $line, $m)) $env[$m[1]] = preg_replace('/^(["\'])(.*)\1$/', '$2', $m[2]);
        }
        return $env;
    }
}
