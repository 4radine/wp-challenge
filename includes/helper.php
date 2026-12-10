<?php
function e(?string $teks): string
{
    return htmlspecialchars($teks ?? "", ENT_QUOTES, "UTF-8");
}