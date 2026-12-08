<?php
namespace Deployer;

require 'recipe/laravel.php';

set('application', 'todo');
set('repository', 'https://github.com/AlbertoCarri/todo.git');
set('branch', 'main');
set('keep_releases', 5);

host('deployer.cipfpbatoi.es')
    ->set('remote_user', 'sa04-deployer')
    ->set('deploy_path', '/var/www/es-cipfpbatoi-deployer/html');

// Reinicia php-fpm al acabar para que OPcache cargue el código nuevo
task('reload:php-fpm', function () {
    run('sudo /usr/bin/systemctl restart php8.5-fpm');
});

after('deploy:failed', 'deploy:unlock');
after('deploy', 'reload:php-fpm');

// SOLO para el primer deploy (aún no existe el .env). Bórralo después.
task('artisan:migrate', function () {
    writeln('Skipping artisan:migrate');
});