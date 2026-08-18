<?php

echo view('layouts/header');

echo view('layouts/sidebar');

echo $this->renderSection('content');

echo view('layouts/footer');