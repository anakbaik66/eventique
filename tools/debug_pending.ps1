$ErrorActionPreference='Stop'
$admin = New-Object Microsoft.PowerShell.Commands.WebRequestSession
Write-Host 'Logging in as admin...'
Invoke-WebRequest -Uri 'http://localhost/eventique/auth/login' -Method Post -Body @{email='admin@gmail.com'; password='admin123'} -WebSession $admin -UseBasicParsing -ErrorAction Stop | Out-Null
Write-Host 'Fetching pending page...'
Invoke-WebRequest -Uri 'http://localhost/eventique/vendor/pending' -WebSession $admin -UseBasicParsing -OutFile 'C:\xampp\htdocs\eventique\tools\pending.html' -ErrorAction Stop
Write-Host 'Saved pending.html'
$matches = Select-String -Path 'C:\xampp\htdocs\eventique\tools\pending.html' -Pattern 'AutoTest Vendor' -Context 0,5 -SimpleMatch
if ($matches) {
    foreach ($m in $matches) {
        Write-Host '--- Match ---'
        Write-Host $m.Line
        foreach ($c in $m.Context.PostContext) { Write-Host $c }
    }
} else {
    Write-Host 'No vendor name match found in pending.html'
}
# Also show first 2000 chars of file for inspection
$content = Get-Content 'C:\xampp\htdocs\eventique\tools\pending.html' -Raw
Write-Host '---- File snippet (first 2000 chars) ----'
Write-Host $content.Substring(0, [Math]::Min(2000, $content.Length))
