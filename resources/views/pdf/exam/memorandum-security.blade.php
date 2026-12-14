@extends('pdf.layouts.base')

@section('title')
    Служебная записка на охрану
@endsection

@section('content')
<div style="text-align: right; line-height: 1.2;">
    <p style="margin: 0;">Начальнику отдела безопасности</p>
    <p style="margin: 0;">Иютину И.М.</p>
    <p style="margin: 0;">
        Рязановой {{ mb_substr($director->name, 0, 1) }}.{{ $director->patronymic ? ' ' . mb_substr($director->patronymic, 0, 1) . '.' : '' }}
    </p>
    <p style="margin: 0;">{{ $date->copy()->format('d.m.Y') }}</p>
</div>

<div class="text-center">Служебная записка.</div>

<div class="red-line mb-20">
    Направляю информацию об иностранных гражданах, сдающих экзамен о владении 
    русским языком, знании истории России и основ законодательства Российской Федерации на уровне, 
    соответствующем цели получения {{ 'разрешения на работу или патента' }}, 
    {{ $date->locale('ru')->translatedFormat('d F Y') . ' г.' }}  
    с {{ $earliestTime->format('H:i') }} до {{ $latestTime->format('H:i') }} 
    {{-- {{ $address->room_type ? match ($address->room_type) {
        'auditorium' => 'в аудитории',
        'office' => 'в кабинете',
        'laboratory' => 'в лаборатории',
        default => 'в помещении',
    } : '' }}
    {{ $address->room }}
    {{ $address->building ? ", $address->building корпус" : '' }}: --}}
</div>

<table class="table bordered-table mb-20">
    <tbody>
    @foreach ($enrollments as $enrollment)
        <tr>
            <td class="text-left px-5">{{ $enrollment->foreignNational->surname }}</td>
            <td class="text-left px-5">{{ $enrollment->foreignNational->name }}</td>
            <td class="text-left px-5">{{ $enrollment->foreignNational->patronymic }}</td>
        </tr>
    @endforeach
    </tbody>
</table>

<table width="100%" style="border-collapse: collapse;">
    <tr>
        <td align="left">Директор ЦТИГ</td>
        <td align="right">
            {{ mb_substr($director->name, 0, 1) }}.{{ $director->patronymic ? ' ' . mb_substr($director->patronymic, 0, 1) . '.' : '' }}
            {{ $director->surname }}
        </td>
    </tr>
</table>
@endsection