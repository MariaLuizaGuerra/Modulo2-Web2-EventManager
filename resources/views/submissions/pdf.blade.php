<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; margin: 0; }
        .top { background: #4f46e5; color: #fff; padding: 28px; text-align: center; }
        .top h1 { margin: 0; font-size: 22px; }
        .box { margin: 30px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 10px; border-bottom: 1px solid #e5e7eb; font-size: 13px; }
        td.l { width: 35%; font-weight: bold; color: #4b5563; }
        .ok { margin-top: 25px; padding: 12px; background: #dcfce7; color: #166534; text-align: center; font-weight: bold; }
        .foot { margin-top: 30px; font-size: 11px; color: #6b7280; text-align: center; }
    </style>
</head>
<body>
    <div class="top">
        <h1>Comprovante de Submissão</h1>
        <p>EventManager — Gestor de Eventos Acadêmicos</p>
    </div>
    <div class="box">
        <table>
            <tr><td class="l">Protocolo</td><td>#{{ str_pad($submission->id, 6, '0', STR_PAD_LEFT) }}</td></tr>
            <tr><td class="l">Evento</td><td>{{ $submission->event->title }}</td></tr>
            <tr><td class="l">Data do evento</td><td>{{ $submission->event->date->format('d/m/Y') }}</td></tr>
            <tr><td class="l">Participante</td><td>{{ $submission->user->name }} ({{ $submission->user->email }})</td></tr>
            <tr><td class="l">Título do trabalho</td><td>{{ $submission->title }}</td></tr>
            <tr><td class="l">Resumo</td><td>{{ $submission->abstract }}</td></tr>
            <tr><td class="l">Enviado em</td><td>{{ $submission->created_at->timezone('America/Sao_Paulo')->format('d/m/Y H:i') }}</td></tr>
        </table>
        <div class="ok">Submissão recebida com sucesso</div>
        <p class="foot">Documento gerado em {{ now()->timezone('America/Sao_Paulo')->format('d/m/Y H:i') }}</p>
    </div>
</body>
</html>
