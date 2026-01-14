<?php

class ilOurUIDemoUIHookGUI extends ilUIHookPluginGUI
{
    function getHTML(string $a_comp, string $a_part, array $a_par = []): array
    {
        if ($a_comp == 'Services/Dashboard' && $a_part == 'center_column') {
            return ['mode' => self::PREPEND, 'html' => '<center><b>QQQQQQQQQQQ</b></center>'];
        }

        return ['mode' => self::KEEP, 'html' => ''];
    }
}
