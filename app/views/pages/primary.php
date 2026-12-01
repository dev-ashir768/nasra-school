<?php
$stages = require APP_PATH . '/data/academic-stages.php';
$stage  = $stages['primary'];
partial('academic-stage', ['stage' => $stage]);
