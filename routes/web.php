<?php

// Rotas de alunos

$router->get(
    '/alunos',
    'AlunoController@index'
);

$router->get(
    '/alunos/create',
    'AlunoController@create'
);

$router->post(
    '/alunos/store',
    'AlunoController@store'
);

$router->get(
    '/alunos/edit',
    'AlunoController@edit'
);

$router->post(
    '/alunos/update',
    'AlunoController@update'
);

$router->get(
    '/alunos/delete',
    'AlunoController@delete'
);


// Rotas de usuários

$router->get(
    '/usuarios',
    'UsuarioController@index'
);

$router->get(
    '/usuarios/create',
    'UsuarioController@create'
);  

$router->post(
    '/usuarios/store',
    'UsuarioController@store'
);

$router->get(
    '/usuarios/edit',
    'UsuarioController@edit'
);

$router->post(
    '/usuarios/update',
    'UsuarioController@update'
);

$router->get(
    '/usuarios/delete',
    'UsuarioController@delete'
);


// Dashboard

$router->get(
    '/dashboard',
    'DashboardController@index'
);


// Rotas de autenticação

$router->get(
    '/login',
    'AuthController@login'
);

$router->post(
    '/login/autenticar',
    'AuthController@autenticar'
);

$router->get(
    '/logout',
    'AuthController@logout'
);


// Rotas do módulo de pacientes (substitui gradualmente o antigo módulo de alunos)
$router->get('/pacientes', 'PacienteController@index');
$router->get('/pacientes/create', 'PacienteController@create');
$router->post('/pacientes/store', 'PacienteController@store');
$router->get('/pacientes/edit', 'PacienteController@edit');
$router->post('/pacientes/update', 'PacienteController@update');
$router->get('/pacientes/desativar', 'PacienteController@desativar');
$router->get('/pacientes/reativar', 'PacienteController@reativar');


// Rotas do módulo de atendimentos realizados
$router->get('/atendimentos', 'AtendimentoController@index');
$router->get('/atendimentos/create', 'AtendimentoController@create');
$router->post('/atendimentos/store', 'AtendimentoController@store');

// Histórico individual de atendimentos por paciente
$router->get('/atendimentos/paciente', 'AtendimentoController@historicoPaciente');
