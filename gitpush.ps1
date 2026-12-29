param(
    [Parameter(Mandatory = $true, ValueFromRemainingArguments = $true)]
    [string[]]$Message
)

# .\gitpush.ps1 Fixed login bug

$commitMessage = $Message -join " "

git add .

if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

git commit -m $commitMessage

if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }

git push

if ($LASTEXITCODE -ne 0) { exit $LASTEXITCODE }
