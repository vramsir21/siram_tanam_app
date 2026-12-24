<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Plant master data model with user scoping and soft delete. */
class M_Tanaman extends MY_Model
{
    protected $table = 'tb_tanaman';
    protected $primaryKey = 'id_tanaman';
}
