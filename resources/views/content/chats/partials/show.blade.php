@extends('layouts/contentNavbarLayout')

@section('title', trns($route))

@section('content')
<h4 class="py-3 mb-4">
    <span class="text-muted fw-light">
        <a href="{{ route('dashboard-analytics') }}">{{ trns('Dashboard') }}</a> /
    </span> {{ trns($route) }}
</h4>

<hr class="my-5" />

<div class="card p-3">
    <h5>{{ trns("Conversation ID:") }} {{ $conversation->id }}</h5>
    <p>{{ trns("Created at:") }} {{ \Carbon\Carbon::parse($conversation->created_at)->format('Y-m-d H:i') }}</p>
    <hr>

    <h6>{{ trns("Participants:") }}</h6>
    <ul>
        @foreach($participants as $participant)
            <li>{{ $participant->user_name ?? 'N/A' }} ({{ class_basename($participant->messageable_type) }})</li>
        @endforeach
    </ul>

    <hr>
    <h6>{{ trns("Messages:") }}</h6>
    <ul class="messages-list">
        @php
            // أول participant نعتبره المرسل الأساسي
            $firstParticipantId = $participants->first()->messageable_id ?? null;
        @endphp

        @foreach($messages as $message)
            <li class="message-item {{ $message->messageable_id == $firstParticipantId ? 'right' : 'left' }}">
                <div class="message-content">
                    <strong>{{ $message->user_name ?? 'N/A' }}:</strong> {{ $message->body }}
                    <small class="text-muted">({{ \Carbon\Carbon::parse($message->created_at)->format('H:i') }})</small>
                </div>
            </li>
        @endforeach
    </ul>
</div>

<style>
.messages-list {
    list-style: none;
    padding: 0;
}

.message-item {
    margin: 10px 0;
    display: flex;
}

.message-item.left {
    justify-content: flex-start;
}

.message-item.right {
    justify-content: flex-end;
}

.message-content {
    max-width: 60%;
    padding: 8px 12px;
    border-radius: 12px;
    background-color: #f1f1f1;
}

.message-item.right .message-content {
    background-color: #38caef;
    color: #fff;
}
</style>
@endsection
