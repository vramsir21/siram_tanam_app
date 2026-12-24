<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('format_title_text'))
{
    /* Normalize database text into Title Case and escape HTML output. */
    function format_title_text($value)
    {
        $normalized = ucwords(strtolower(trim((string) $value)));
        return html_escape($normalized);
    }
}

if (!function_exists('format_sentence_text'))
{
    /* Normalize database text into Sentence case and escape HTML output. */
    function format_sentence_text($value)
    {
        $normalized = ucfirst(strtolower(trim((string) $value)));
        return html_escape($normalized);
    }
}

if (!function_exists('format_raw_escaped'))
{
    /* Escape HTML output while preserving the original string casing. */
    function format_raw_escaped($value)
    {
        return html_escape(trim((string) $value));
    }
}
