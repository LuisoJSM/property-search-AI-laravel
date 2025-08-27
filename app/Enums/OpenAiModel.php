<?php

namespace App\Enums;

enum OpenAiModel: string
{
    case GPT4O = 'gpt-4o';                      // Último modelo base de GPT-4o
    case GPT4O_MINI = 'gpt-4o-mini';            // Versión más ligera y económica de GPT-4o
    case GPT4 = 'gpt-4';                        // Modelo base GPT-4 original
    case GPT4_TURBO = 'gpt-4-turbo';            // Versión actualizada de GPT-4
    case GPT3_5_TURBO = 'gpt-3.5-turbo';        // Modelo más económico, buena relación calidad/precio
}
