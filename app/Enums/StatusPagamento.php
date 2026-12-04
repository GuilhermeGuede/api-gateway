<?php

namespace App\Enums;

enum StatusPagamento: string
{
    case PENDENTE = 'pendente';
    case APROVADO = 'aprovado';
    case RECUSADO = 'recusado';
    case FALHOU = 'falhou';
}
