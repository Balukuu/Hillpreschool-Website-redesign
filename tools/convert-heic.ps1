# Converts the iPhone HEIC photos in Images/ to JPEG copies in tools/heic-converted/.
# Windows only (uses the built-in image codecs). The originals are never changed.
Add-Type -AssemblyName PresentationCore
$root = Split-Path $PSScriptRoot
$out  = Join-Path $PSScriptRoot 'heic-converted'
New-Item -ItemType Directory -Force $out | Out-Null
Get-ChildItem (Join-Path $root 'Images') -Filter *.heic | ForEach-Object {
  $s = [IO.File]::OpenRead($_.FullName)
  $d = [Windows.Media.Imaging.BitmapDecoder]::Create($s, 'PreservePixelFormat', 'OnLoad')
  $e = New-Object Windows.Media.Imaging.JpegBitmapEncoder
  $e.QualityLevel = 95
  # Wrapping only the pixels leaves camera and location data behind.
  $e.Frames.Add([Windows.Media.Imaging.BitmapFrame]::Create([Windows.Media.Imaging.BitmapSource]$d.Frames[0], $null, $null, $null))
  $o = [IO.File]::Create((Join-Path $out ($_.BaseName + '.jpg')))
  $e.Save($o); $o.Close(); $s.Close()
  "converted $($_.Name)"
}
