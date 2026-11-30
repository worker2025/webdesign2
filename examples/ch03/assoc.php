<?php 
$student = ["name" => "سارا", "age" => 20, "courses" => ["وب", "پایگاه داده"]];
echo $student["name"], " ", $student["courses"][1], "\n";
$student["city"] = "شیراز";
foreach ($student as $key => $value) {
    echo $key, ": ", is_array($value) ? implode("، ", $value) : $value, "\n";
}
var_dump(isset($student["phone"]), array_key_exists("age", $student));
echo json_encode($student, JSON_UNESCAPED_UNICODE), "\n";
$decoded = json_decode('{"a":1,"b":[2,3]}', true);
echo $decoded["b"][1], "\n";
