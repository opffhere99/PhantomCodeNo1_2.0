rule Phantom_PhantomCodeNo1_Agent
{
    meta:
        author = "PhantomCodeNo1"
        description = "Detects Phantom Lab Agent"
        date = "2026-08-30"
        severity = "high"

    strings:
        $s1 = "PHANTOM_C2_KEY_2024" ascii wide
        $s2 = "X-Agent-Token" ascii wide
        $s3 = "GetAsyncKeyState" ascii wide
        $s4 = "Add-MpPreference -ExclusionPath" ascii wide nocase
        $s5 = "svchost.bat" ascii wide

    condition:
        any of them
}