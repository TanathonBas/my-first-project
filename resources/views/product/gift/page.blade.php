@extends('layouts.main')

@section('title')
GIFT
@endsection

@section('content')
<h1>GIFT ของขวัญจากใจ</h1>
<?php
$name = "GIFT";
$age = 18;
$gpa = 3.99;
echo "ชื่อ:" . $name . "<br>";
?>

<br>
<?= "อายุ:" . $age . "<br>"; ?>
<br>

{{ "เกรดเฉลี่ย:". $gpa }}

@endsection