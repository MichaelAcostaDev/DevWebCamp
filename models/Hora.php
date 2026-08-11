<?php

namespace Model;

class Hora extends ActiveRecord
{
    protected static $tabla = 'Horas';
    protected static $columnasDB = ['id', 'hora'];

    public $id;
    public $hora;
}