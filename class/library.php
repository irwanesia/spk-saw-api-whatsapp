<?php
class library
{
  public function angka($data)
  {
    return number_format(doubleval($data), 0, ",", ".");
  }

  public function angka_des($data, $koma = 4)
  {
    return number_format(doubleVal($data), $koma, ",", ".");
  }
}
