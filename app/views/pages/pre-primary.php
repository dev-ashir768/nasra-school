<?php
$stages = require APP_PATH . '/data/academic-stages.php';
$stage  = $stages['pre-primary'];
partial('academic-stage', ['stage' => $stage]);
