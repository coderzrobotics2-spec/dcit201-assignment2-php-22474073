<?php

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}