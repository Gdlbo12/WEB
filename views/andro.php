<?php
    $is_image = $url == '/andro/img';
    $is_info = $url == '/andro/info';
?>
<h1>Андромеда</h1>
<a href="/adnro/img">Картика</a>
<a href="/adnro/info">Описание</a>

<?php
    // объявили переменную, которая True если адрес совпадает с адресом с страницы с картинкой
    $is_image = $url == "/andromeda/image"; 
?>

<ul class="nav nav-pills">
  <li class="nav-item">
    <a class="nav-link <?= $is_image ? "active" : '' ?>" href="/andromeda/image">
        Картинка
    </a>
  </li>
  <!-- ... -->
</ul>

<?php if ($is_image) { ?>
  <img src="" alt=""
<?php } else if ($is_info) { ?>
   Далеко-далеко за словесными горами в стране гласных и согласных живут рыбные тексты. Которое ведущими проектах буквенных большой
    рыбного даль живет наш раз запятых заголовок переписали ему, дорогу залетают, меня собрал Lorem вдали.
<?php } ?>