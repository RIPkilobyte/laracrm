@extends('admin.layouts.app')

@section('title', 'Список заявок')

@section('content')
    <h1>Заявки</h1>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.tickets.index') }}" class="row g-3">
                <div class="col-md-2">
                    <label for="status" class="form-label">Статус</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">Все</option>
                        <option value="new" @selected(request('status') == 'new')>Новый</option>
                        <option value="in_progress" @selected(request('status') == 'in_progress')>В работе</option>
                        <option value="processed" @selected(request('status') == 'processed')>Обработан</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="email" class="form-label">Email клиента</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ request('email') }}">
                </div>
                <div class="col-md-3">
                    <label for="phone" class="form-label">Телефон</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="{{ request('phone') }}">
                </div>
                <div class="col-md-2">
                    <label for="date_from" class="form-label">Дата с</label>
                    <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label for="date_to" class="form-label">Дата по</label>
                    <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Применить фильтры</button>
                    <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary">Сбросить</a>
                </div>
            </form>
        </div>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Клиент</th>
                <th>Телефон</th>
                <th>Email</th>
                <th>Тема</th>
                <th>Статус</th>
                <th>Создана</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->id }}</td>
                    <td>{{ $ticket->customer->name }}</td>
                    <td>{{ $ticket->customer->phone }}</td>
                    <td>{{ $ticket->customer->email ?? '-' }}</td>
                    <td>{{ $ticket->subject }}</td>
                    <td>
                        @switch($ticket->status)
                            @case('new') <span class="badge bg-primary">Новый</span> @break
                            @case('in_progress') <span class="badge bg-warning">В работе</span> @break
                            @case('processed') <span class="badge bg-success">Обработан</span> @break
                        @endswitch
                    </td>
                    <td>{{ $ticket->created_at->format('d.m.Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.tickets.show', $ticket) }}" class="btn btn-sm btn-info">Просмотр</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center">Нет заявок</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $tickets->withQueryString()->links() }}
@endsection
