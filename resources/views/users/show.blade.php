@extends('layout')

@section('content')
<div class="card shadow-sm border-0 col-md-6 mx-auto">
    <div class="card-header bg-info text-white">
        <h5 class="mb-0"><i class="bi bi-person-vcard me-2"></i>Detalhes do Usuário</h5>
    </div>
    <div class="card-body">
        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item"><strong>ID:</strong> {{ $user->id }}</li>
            <li class="list-group-item"><strong>Nome:</strong> {{ $user->nome }}</li>
            <li class="list-group-item"><strong>E-mail:</strong> {{ $user->email }}</li>
            <li class="list-group-item"><strong>CPF:</strong> {{ $user->cpf }}</li>
            <li class="list-group-item"><strong>Telefone:</strong> {{ $user->telefone }}</li>
            <li class="list-group-item"><strong>Data de Nascimento:</strong> {{ \Carbon\Carbon::parse($user->data_nascimento)->format('d/m/Y') }}</li>
            <li class="list-group-item"><strong>Data de Cadastro:</strong> {{ $user->created_at->format('d/m/Y H:i:s') }}</li>
        </ul>
        <div class="d-flex justify-content-between">
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Voltar</a>
            <a href="{{ route('users.edit', $user) }}" class="btn btn-warning"><i class="bi bi-pencil-square me-1"></i> Editar</a>
        </div>
    </div>
</div>
@endsection