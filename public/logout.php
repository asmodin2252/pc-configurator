<?php
require __DIR__ . '/../src/crud.php';

logout();
flash('ok', 'Ви вийшли з системи.');
redirect('/login.php');
