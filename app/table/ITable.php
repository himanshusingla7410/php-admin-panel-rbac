<?php

interface ITable {
    public function title();
    public function data();
    public function columns();
    public function theads();
    public function get();
}