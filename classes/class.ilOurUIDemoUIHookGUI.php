<?php

class ilOurUIDemoUIHookGUI extends ilUIHookPluginGUI
{
    function getHTML(string $a_comp, string $a_part, array $a_par = []): array
    {
        global $DIC;
        // Get the root logger channel
        $log = $DIC->logger()->root();
        $log->info("QQQ component='$a_comp' part='$a_part'");

        if ($a_comp == 'Services/Dashboard' && $a_part == 'center_column') {
            return ['mode' => self::PREPEND, 'html' => '<center><b>QQQQQQQQQQQ</b></center>'];
        }

        return ['mode' => self::KEEP, 'html' => ''];
    }
}
