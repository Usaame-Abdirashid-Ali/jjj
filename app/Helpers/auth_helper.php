<?php

function current_user(): ?array
{
    return session()->get('user');
}

function is_admin(): bool
{
    $u = current_user();
    return $u && (($u['role'] ?? '') === 'Admin');
}

function user_id(): int
{
    $u = current_user();
    return (int) ($u['id'] ?? 0);
}
