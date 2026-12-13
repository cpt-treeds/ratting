param(
    [Parameter(Mandatory=$true)][string]$ServerUrl,
    [Parameter(Mandatory=$true)][string]$Token,
    [Parameter(Mandatory=$true)][string]$CharacterId,
    [string]$LogDirectory = (Join-Path $env:USERPROFILE 'Documents\EVE\logs\Gamelogs'),
    [int]$IntervalSeconds = 30
)

$ErrorActionPreference = 'Stop'
[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12
$endpoint = $ServerUrl.TrimEnd('/') + '/ratting/api/combat-logs'
$statePath = Join-Path $env:LOCALAPPDATA 'SeAT-Ratting\upload-state.json'
$stateDir = Split-Path $statePath -Parent
New-Item -ItemType Directory -Force -Path $stateDir | Out-Null

$state = @{}
if (Test-Path $statePath) {
    try { $loaded = Get-Content $statePath -Raw | ConvertFrom-Json; foreach ($property in $loaded.PSObject.Properties) { $state[$property.Name] = [string]$property.Value } } catch { $state = @{} }
}

Write-Host "SeAT Ratting Gamelog uploader started. Watching $LogDirectory"
Write-Host "Press Ctrl+C to stop."

while ($true) {
    if (Test-Path $LogDirectory) {
        Get-ChildItem -LiteralPath $LogDirectory -Filter "*_$CharacterId.txt" -File | ForEach-Object {
            $file = $_
            $key = $file.FullName
            $signature = "$($file.Length)|$($file.LastWriteTimeUtc.Ticks)"
            if ($state.ContainsKey($key) -and $state[$key] -eq $signature) { return }

            try {
                $bytes = [System.IO.File]::ReadAllBytes($file.FullName)
                $client = [System.Net.Http.HttpClient]::new()
                $client.DefaultRequestHeaders.Authorization = [System.Net.Http.Headers.AuthenticationHeaderValue]::new('Bearer', $Token)
                $content = [System.Net.Http.ByteArrayContent]::new($bytes)
                $content.Headers.ContentType = [System.Net.Http.Headers.MediaTypeHeaderValue]::new('text/plain')
                $request = [System.Net.Http.HttpRequestMessage]::new([System.Net.Http.HttpMethod]::Post, $endpoint)
                $request.Headers.Add('X-Log-Filename', $file.Name)
                $request.Content = $content
                $response = $client.SendAsync($request).GetAwaiter().GetResult()
                $body = $response.Content.ReadAsStringAsync().GetAwaiter().GetResult()
                if ($response.IsSuccessStatusCode) {
                    Write-Host "Uploaded $($file.Name): $body"
                    $state[$key] = $signature
                    $state | ConvertTo-Json -Depth 5 | Set-Content -Path $statePath -Encoding UTF8
                } else {
                    Write-Warning "Upload failed for $($file.Name): $([int]$response.StatusCode) $body"
                }
                $request.Dispose()
                $client.Dispose()
            } catch {
                Write-Warning "Could not upload $($file.Name): $_"
            }
        }
    }
    Start-Sleep -Seconds $IntervalSeconds
}
