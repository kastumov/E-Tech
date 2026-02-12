<?php
  error_reporting(0); 
$to = "danil.czukanov@bk.ru"; // емайл получателя данных из формы
$tema = "Вам пришло сообщение от пользователя сайта!"; // тема полученного емайла
$body = "ФИО: ".$_POST['name']."<br>";//присвоить переменной значение, полученное из формы name="name"
$body .= "Телефон: ".$_POST['phone']."<br>"; //полученное из формы name="phone"
$body .= "E-mail: ".$_POST['email']."<br>"; //полученное из формы name="email"
$body .= "Интересующий товар/услуга: ".$_POST['interest']."<br>"; //полученное из формы name="interest"
$body .= "Сообщение: ".$_POST['text-area']."<br>"; //полученное из формы name="text-area"
$headers = 'MIME-Version: 1.0' . "\r\n"; // заголовок соответствует формату плюс символ перевода строки
$headers .= 'Content-type: text/html; charset=utf-8' . "\r\n"; // указывает на тип посылаемого контента

//Отправка данных
  If (mail($to, $tema, $body, $headers)) {
    $message = 'Сообщение отправлено!';
  } else {
    $message = 'Ошибка!';
  }

//отправляет получателю на емайл значения переменных
$name=$_POST['name'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$interest=$_POST['interest'];
$textarea=$_POST['text-area'];

define('db_host', 'MySQL-5.7');
define('db_user', 'root');
define('db_password', '');
define('db_name', 'ETech');

$mysql = @new mysqli(db_host, db_user, db_password, db_name);
if ($mysql->connect_errno) $message .= "\nОшибка подключения к БД!";
$mysql->set_charset('utf8');
$sql = "INSERT INTO feedback (name, phone, email, interest, text) VALUES ('$name', '$phone', '$email', '$interest', '$textarea')";
if ($mysql->query($sql) === TRUE) {
   $message .= "\nДанные сохранены в БД!";
}
else {
   $message .= "\nОшибка сохранения данных в БД!: ".$sql."<br>".$mysql->error;
}
$mysql->close();

$response = ['message' => $message];

  echo json_encode($response); 
  
?>