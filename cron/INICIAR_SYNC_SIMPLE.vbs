Set objShell = CreateObject("WScript.Shell")
objShell.Run "cmd /c cd /d " & Chr(34) & "c:\xampp\htdocs\dashboard\cron" & Chr(34) & " && SYNC_AUTO_SIMPLE.bat", 1, False
