$ErrorActionPreference='Stop'
$ts = [int](Get-Date -UFormat %s)
$rand = "autovendor$ts@example.com"
Write-Host "Using test email: $rand"
# Register
$session = New-Object Microsoft.PowerShell.Commands.WebRequestSession
Invoke-WebRequest -Uri 'http://localhost/eventique/auth/register?next=vendor/apply' -Method Post -Body @{nama='Auto Vendor'; email=$rand; password='Secret123!'; confirm_password='Secret123!'} -WebSession $session -UseBasicParsing -MaximumRedirection 0 -ErrorAction SilentlyContinue
Write-Host 'Register attempted'
# Login with next
$r2 = Invoke-WebRequest -Uri 'http://localhost/eventique/auth/login' -Method Post -Body @{email=$rand; password='Secret123!'; next='vendor/apply'} -WebSession $session -UseBasicParsing -ErrorAction Stop
Write-Host "Login (user) final URI: $($r2.BaseResponse.ResponseUri.AbsoluteUri)"
# Submit vendor application
Invoke-WebRequest -Uri 'http://localhost/eventique/vendor/apply' -Method Post -Body @{nama_usaha = "AutoTest Vendor $ts"; kategori_layanan='Test'; harga_minimal='100000'; kontak='08123456789'; alamat='Jakarta'; deskripsi='Auto test'} -WebSession $session -UseBasicParsing -ErrorAction Stop | Out-Null
Write-Host 'Vendor apply submitted'
# Admin login
$admin = New-Object Microsoft.PowerShell.Commands.WebRequestSession
$adm = Invoke-WebRequest -Uri 'http://localhost/eventique/auth/login' -Method Post -Body @{email='admin@gmail.com'; password='admin123'} -WebSession $admin -UseBasicParsing -ErrorAction Stop
Write-Host "Login (admin) final URI: $($adm.BaseResponse.ResponseUri.AbsoluteUri)"
# Fetch pending
$pending = Invoke-WebRequest -Uri 'http://localhost/eventique/vendor/pending' -WebSession $admin -UseBasicParsing -ErrorAction Stop
$content = $pending.Content
if ($content -match 'vendor/approve/(\d+)') { $id=$matches[1]; Write-Host "Found pending vendor id: $id" } else { Write-Host 'Could not find pending vendor in admin pending list.'; exit 1 }
# Approve
Invoke-WebRequest -Uri ("http://localhost/eventique/vendor/approve/" + $id) -WebSession $admin -UseBasicParsing -Method Get -ErrorAction Stop | Out-Null
Write-Host 'Approve request sent'
# Verify vendor removed from pending
$pending2 = Invoke-WebRequest -Uri 'http://localhost/eventique/vendor/pending' -WebSession $admin -UseBasicParsing -ErrorAction Stop
if ($pending2.Content -match $id) { Write-Host 'Vendor id still in pending page - approve may have failed'; exit 1 } else { Write-Host 'Vendor approved and no longer pending.' }
Write-Host 'SMOKE TEST COMPLETED OK'