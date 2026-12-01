<?php
$stages = require APP_PATH . '/data/academic-stages.php';
$stage  = $stages['higher-secondary'];
partial('academic-stage', ['stage' => $stage]);
