<?php
/**
 * One definition of every form. build.php uses it to draw the form and
 * forms/lib/handler.php uses it to check what people send, so they always match.
 *
 * Field keys: type, label, required, options, help, max, autocomplete, half (half width), group (starts a new section)
 */
$classes = ['Nursery', 'P.1', 'P.2', 'P.3', 'P.4', 'P.5', 'P.6'];
$services = json_decode(file_get_contents(dirname(__DIR__) . '/data/services.json'), true);
$serviceNames = array_column($services, 'name');

$name  = fn(string $l = 'Your name') => ['type' => 'text', 'label' => $l, 'required' => true, 'max' => 100, 'autocomplete' => 'name', 'half' => true];
$phone = ['type' => 'tel', 'label' => 'Phone number', 'required' => true, 'max' => 25, 'autocomplete' => 'tel', 'half' => true, 'help' => 'For example 0772 000000'];
$email = ['type' => 'email', 'label' => 'Email address', 'max' => 150, 'autocomplete' => 'email', 'half' => true, 'help' => defined('FORMS_ENDPOINT') && FORMS_ENDPOINT !== '' ? 'So that we can reply to you.' : 'We will send you a confirmation here.'];
$privacy = ['type' => 'consent', 'label' => 'I agree that the school may use these details to deal with my request, as explained in the <a href="/privacy/">privacy notice</a>.', 'plain' => 'Agrees to privacy notice', 'required' => true];

return [
    'apply' => [
        'title' => 'Application for a place', 'prefix' => 'HPS', 'inbox' => 'ADMISSIONS', 'button' => 'Send application',
        'next' => [
            'We will read your application and call you to arrange a visit.',
            'Your child will have a friendly assessment so that we can plan the right support.',
            'We will tell you about a place, the current fees and the joining date.',
        ],
        'fields' => [
            'child_name'   => ['group' => 'About your child', 'type' => 'text', 'label' => "Child's full name", 'required' => true, 'max' => 100, 'half' => true],
            'child_dob'    => ['type' => 'date', 'label' => 'Date of birth', 'required' => true, 'rule' => 'dob', 'half' => true],
            'child_gender' => ['type' => 'select', 'label' => 'Gender', 'required' => true, 'options' => ['Girl', 'Boy'], 'half' => true],
            'class'        => ['type' => 'select', 'label' => 'Class applying for', 'required' => true, 'options' => $classes, 'half' => true],
            'school'       => ['type' => 'text', 'label' => 'Current or previous school', 'max' => 120, 'help' => 'Leave empty if this is the first school.'],
            'needs'        => ['group' => 'Learning needs', 'intro' => 'You do not have to fill in this part. It helps us to support your child, and only the people who handle admissions will read it.',
                               'type' => 'radio', 'label' => 'Does your child have any learning, health or developmental needs we should know about?', 'options' => ['Yes', 'No', 'I prefer to discuss this']],
            'needs_detail' => ['type' => 'textarea', 'label' => 'Tell us what would help your child', 'max' => 2000],
            'reports'      => ['type' => 'file', 'label' => 'Reports or other documents', 'multiple' => 3, 'help' => 'Up to 3 files. PDF, JPG or PNG, 5 MB each.'],
            'parent_name'  => ['group' => 'Parent or guardian'] + $name('Your full name'),
            'relationship' => ['type' => 'select', 'label' => 'Relationship to the child', 'required' => true, 'options' => ['Mother', 'Father', 'Guardian', 'Other relative', 'Other'], 'half' => true],
            'phone'        => $phone,
            'whatsapp'     => ['type' => 'tel', 'label' => 'WhatsApp number', 'max' => 25, 'half' => true, 'help' => 'If it is different from your phone number.'],
            'email'        => $email,
            'address'      => ['type' => 'text', 'label' => 'Home address', 'required' => true, 'max' => 200, 'autocomplete' => 'street-address', 'half' => true, 'help' => 'Area or village is enough.'],
            'start_term'   => ['group' => 'Joining us', 'type' => 'select', 'label' => 'When would you like to start?', 'required' => true, 'options' => ['As soon as possible', 'Term One', 'Term Two', 'Term Three'], 'half' => true],
            'heard'        => ['type' => 'select', 'label' => 'How did you hear about us?', 'options' => ['Friend or family', 'Another parent at the school', 'Social media', 'Internet search', 'Doctor or therapist', 'Church', 'Passed by the school', 'Other'], 'half' => true],
            'consent'      => $privacy,
        ],
    ],

    'visit' => [
        'title' => 'Visit or assessment request', 'prefix' => 'HPS-V', 'inbox' => 'ADMISSIONS', 'button' => 'Send request',
        'next' => ['This is a request, not a confirmed booking.', 'We will call you or send a WhatsApp message to agree the day and time.'],
        'fields' => [
            'visit_type'  => ['type' => 'radio', 'label' => 'What would you like?', 'required' => true, 'options' => ['School tour', 'Academic assessment', 'Therapy or support']],
            'service'     => ['type' => 'select', 'label' => 'Therapy or service you are interested in', 'options' => $serviceNames],
            'parent_name' => $name(),
            'phone'       => $phone,
            'email'       => $email,
            'child_age'   => ['type' => 'text', 'label' => "Child's age", 'max' => 20, 'half' => true],
            'child_class' => ['type' => 'select', 'label' => "Child's class", 'options' => array_merge(['Not in school yet'], $classes, ['P.7 or above']), 'half' => true],
            'date'        => ['type' => 'date', 'label' => 'Preferred date', 'required' => true, 'rule' => 'weekday', 'half' => true, 'help' => 'Monday to Friday.'],
            'time'        => ['type' => 'radio', 'label' => 'Preferred time', 'required' => true, 'options' => ['Morning', 'Midday', 'Afternoon']],
            'notes'       => ['type' => 'textarea', 'label' => 'Anything we should know before you come?', 'max' => 1500],
            'consent'     => $privacy,
        ],
    ],

    'pledge' => [
        'title' => 'Sponsorship or partnership enquiry', 'prefix' => 'HPS-S', 'inbox' => 'SPONSORSHIP', 'button' => 'Send my offer',
        'next' => ['Our team will contact you within 2 working days to agree the details.', 'No payment has been taken.'],
        'fields' => [
            'name'     => ['label' => 'Your name or organisation', 'autocomplete' => 'organization'] + $name(),
            'type'     => ['type' => 'select', 'label' => 'I am a', 'required' => true, 'options' => ['Individual', 'Company', 'Church', 'NGO', 'Alumni of the school'], 'half' => true],
            'phone'    => $phone,
            'email'    => $email,
            'interest' => ['type' => 'radio', 'label' => 'I would like to', 'required' => true, 'options' => ['Sponsor a child', 'Fund a project', 'Give in kind', 'Something else']],
            'pledge'   => ['type' => 'text', 'label' => 'What would you like to give?', 'max' => 200, 'help' => 'A rough idea is fine. No payment is taken on this website.'],
            'contact_method' => ['type' => 'radio', 'label' => 'How should we contact you?', 'required' => true, 'options' => ['Phone call', 'WhatsApp', 'Email']],
            'message'  => ['type' => 'textarea', 'label' => 'Message', 'max' => 2000],
            'consent'  => $privacy,
        ],
    ],

    'volunteer' => [
        'title' => 'Volunteer or school practice application', 'prefix' => 'HPS-H', 'inbox' => 'VOLUNTEERING', 'button' => 'Send application',
        'next' => ['We will read your application and contact you.', 'Everyone who works with our pupils goes through a safeguarding check first.'],
        'fields' => [
            'name'        => $name('Your full name'),
            'phone'       => $phone,
            'email'       => ['required' => true] + $email,
            'type'        => ['type' => 'radio', 'label' => 'I am applying as a', 'required' => true, 'options' => ['Volunteer', 'Student teacher on school practice']],
            'institution' => ['type' => 'text', 'label' => 'College or university', 'max' => 150, 'help' => 'Student teachers only.', 'half' => true],
            'area'        => ['type' => 'select', 'label' => 'Where would you like to help?', 'required' => true, 'options' => ['Classroom', 'Special Needs Centre', 'Therapy support', 'Sports', 'Music and drama'], 'half' => true],
            'availability'=> ['type' => 'text', 'label' => 'When are you available?', 'required' => true, 'max' => 200, 'help' => 'For example 1 February to 30 April, weekdays.'],
            'cv'          => ['type' => 'file', 'label' => 'CV or introduction letter', 'multiple' => 2, 'help' => 'Up to 2 files. PDF, JPG or PNG, 5 MB each.'],
            'motivation'  => ['type' => 'textarea', 'label' => 'Why would you like to join us?', 'required' => true, 'max' => 2000],
            'safeguarding'=> ['type' => 'consent', 'label' => 'I agree to a safeguarding check before I start, as described in our <a href="/safeguarding/">safeguarding page</a>.', 'plain' => 'Agrees to safeguarding check', 'required' => true],
            'consent'     => $privacy,
        ],
    ],

    'contact' => [
        'title' => 'Message from the website', 'prefix' => 'HPS-C', 'inbox' => 'GENERAL', 'button' => 'Send message',
        'next' => ['We will reply as soon as we can.'],
        // The topic chooses the inbox. Addresses are set in .env.
        'route' => ['topic' => ['Admissions' => 'ADMISSIONS', 'Therapy and support' => 'THERAPY', 'Sponsorship' => 'SPONSORSHIP', 'Volunteering' => 'VOLUNTEERING', 'General question' => 'GENERAL']],
        'fields' => [
            'name'    => $name(),
            'phone'   => $phone,
            'email'   => $email,
            'topic'   => ['type' => 'select', 'label' => 'What is it about?', 'required' => true, 'options' => ['Admissions', 'Therapy and support', 'Sponsorship', 'Volunteering', 'General question'], 'half' => true],
            'message' => ['type' => 'textarea', 'label' => 'Your message', 'required' => true, 'max' => 3000],
            'consent' => $privacy,
        ],
    ],

    'updates' => [
        'title' => 'Parent updates sign-up', 'prefix' => 'HPS-U', 'inbox' => 'UPDATES', 'button' => 'Sign me up',
        'next' => ['We will send you term dates, events and reminders.', 'To stop, tell the school at any time.'],
        'any_of' => [['whatsapp', 'email'], 'Give us a WhatsApp number or an email address so that we can reach you.'],
        'fields' => [
            'name'        => $name(),
            'whatsapp'    => ['type' => 'tel', 'label' => 'WhatsApp number', 'max' => 25, 'autocomplete' => 'tel', 'half' => true, 'help' => 'Or give your email address.'],
            'email'       => $email,
            'child_class' => ['type' => 'select', 'label' => "Child's class", 'options' => array_merge($classes, ['Special Needs Centre']), 'half' => true],
            'consent'     => ['type' => 'consent', 'label' => 'Yes, send me school updates. I have read the <a href="/privacy/">privacy notice</a>.', 'plain' => 'Agrees to receive updates', 'required' => true],
        ],
    ],
];
