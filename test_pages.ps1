$loginUrl = "http://localhost:8080/login"
$session = New-Object Microsoft.PowerShell.Commands.WebRequestSession

$loginPage = Invoke-WebRequest -Uri $loginUrl -SessionVariable session -Method Get

$postBody = @{
    username = "admin"
    password = "admin123"
    captcha = "TEST"
}

Write-Host "Attempting login..."
try {
    $loginResponse = Invoke-WebRequest -Uri $loginUrl -WebSession $session -Method Post -Body $postBody -MaximumRedirection 0 -ErrorAction SilentlyContinue
} catch [System.Net.WebException] {
    $loginResponse = $_.Exception.Response
}

$statusCode = [int]$loginResponse.StatusCode
Write-Host "Login response status: $statusCode"
if ($statusCode -eq 302 -or $statusCode -eq 303) {
    Write-Host "Login redirection location: $($loginResponse.Headers.Location)"
} else {
    Write-Host "Login failed! HTML response content snippet:"
    $len = [Math]::Min(1000, $loginResponse.Content.Length)
    Write-Host ($loginResponse.Content.Substring(0, $len))
    exit
}

# Now check pages
$pages = @(
    "http://localhost:8080/dashboard",
    "http://localhost:8080/users",
    "http://localhost:8080/users/edit/2",
    "http://localhost:8080/chat",
    "http://localhost:8080/materials",
    "http://localhost:8080/catalog",
    "http://localhost:8080/catalog/edit/1"
)

foreach ($page in $pages) {
    Write-Host "`nChecking page: $page"
    try {
        $response = Invoke-WebRequest -Uri $page -WebSession $session -Method Get
        $status = [int]$response.StatusCode
        Write-Host "Status code: $status"
        
        # Check if content contains typical CI4 error markers
        if ($response.Content -match "ErrorException" -or $response.Content -match "An uncaught Exception" -or $response.Content -match "SQLSTATE" -or $response.Content -match "Database Exception") {
            Write-Warning "PAGE FAILED WITH AN ERROR!"
            $len = [Math]::Min(2000, $response.Content.Length)
            Write-Host ($response.Content.Substring(0, $len))
        } else {
            Write-Host "Page loaded successfully without any PHP/Database errors!"
        }
    } catch {
        Write-Error "Failed to request $page : $_"
    }
}
