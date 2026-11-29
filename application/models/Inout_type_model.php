<?php

class Inout_type_model extends App_Model
{
    // Tên của loại thu chi
    public static $INOUT_TYPE = [
        1 => 'Thu',
        2 => 'Chi',
    ];

    public function get_table(): string
    {
        return 'inout_types';
    }
}
