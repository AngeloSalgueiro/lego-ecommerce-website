<?php

function slugify(string $name): string
{
    return mb_url_title(mb_strtolower($name));
}
