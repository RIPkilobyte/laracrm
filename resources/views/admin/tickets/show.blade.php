@extends('admin.layouts.app')

@section('title', 'Заявка #' . $ticket->id)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Заявка #{{ $ticket->id }}</h1>
        <a href="{{ route('admin.tickets.index') }}" class="btn btn-secondary">← Назад</a>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">Информация о клиенте</div>
                <div class="card-body">
                    <p><strong>Имя:</strong> {{ $ticket->customer->name }}</p>
                    <p><strong>Телефон:</strong> {{ $ticket->customer->phone }}</p>
                    <p><strong>Email:</strong> {{ $ticket->customer->email ?? 'не указан' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">Детали заявки</div>
                <div class="card-body">
                    <p><strong>Тема:</strong> {{ $ticket->subject }}</p>
                    <p><strong>Сообщение:</strong></p>
                    <p class="border p-3 bg-light">{{ $ticket->message }}</p>
                    <p><strong>Статус:</strong>
                        @switch($ticket->status)
                            @case('new') <span class="badge bg-primary">Новый</span> @break
                            @case('in_progress') <span class="badge bg-warning">В работе</span> @break
                            @case('processed') <span class="badge bg-success">Обработан</span> @break
                        @endswitch
                    </p>
                    <p><strong>Создана:</strong> {{ $ticket->created_at->format('d.m.Y H:i') }}</p>
                    <p><strong>Ответ дан:</strong> {{ $ticket->responded_at?->format('d.m.Y H:i') ?? '—' }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($ticket->getMedia('ticket_files')->count())
        <div class="card mb-4">
            <div class="card-header">Прикреплённые файлы</div>
            <div class="card-body">
                <ul>
                    @foreach($ticket->getMedia('ticket_files') as $media)
                        <li>
                            <a href="{{ $media->getUrl() }}" target="_blank">{{ $media->file_name }}</a>
                            ({{ round($media->size / 1024, 2) }} KB)
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">Изменить статус</div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.tickets.status', $ticket) }}">
                @csrf
                @method('PATCH')
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label for="status" class="form-label">Новый статус</label>
                        <select name="status" id="status" class="form-select">
                            <option value="new" @selected($ticket->status == 'new')>Новый</option>
                            <option value="in_progress" @selected($ticket->status == 'in_progress')>В работе</option>
                            <option value="processed" @selected($ticket->status == 'processed')>Обработан</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Обновить</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
