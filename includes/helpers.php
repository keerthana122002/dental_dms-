<?php
function daysLeft($createdAt, $expiryDays)
{
    if (!$expiryDays) return null;

    $created = new DateTime($createdAt);
    $now = new DateTime();
    $diff = $created->diff($now)->days;

    return max(0, $expiryDays - $diff);
}
