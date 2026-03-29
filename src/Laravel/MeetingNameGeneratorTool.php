<?php

declare(strict_types=1);

namespace URLCV\MeetingNameGenerator\Laravel;

use App\Tools\Contracts\ToolInterface;

class MeetingNameGeneratorTool implements ToolInterface
{
    public function slug(): string
    {
        return 'meeting-name-generator';
    }

    public function name(): string
    {
        return 'Meeting name generator';
    }

    public function summary(): string
    {
        return 'Turn any topic into a calendar-ready title — from “quick sync” to “Alignment Sync on Synergistic Roadmap Realities”.';
    }

    public function descriptionMd(): ?string
    {
        return <<<'MD'
## Meeting name generator

Everyone sends calendar invites. This tool helps you name them — whether you want something **actually usable**, **believably corporate**, or **deliberately ridiculous**.

The **opaque** style includes the full calendar meme energy — e.g. *Alignment Sync on Synergistic Roadmap Realities* when your topic is “roadmap”.

### How it works

- Enter an optional **topic** (or leave it blank for random themes).
- Choose a **style**: sensible, middle-ground, opaque corporate, absurd, or a **mix** of all of them.
- Toggle **acronym spice**, **synergy mode**, and **calendar clichés** for extra flavour.
- Generate several titles at once, copy one or all, and share your settings via the URL.

All generation runs in your browser — nothing is stored on a server.
MD;
    }

    public function categories(): array
    {
        return ['productivity'];
    }

    public function tags(): array
    {
        return ['meetings', 'calendar', 'productivity', 'humor', 'generator', 'remote-work'];
    }

    public function inputSchema(): array
    {
        return [];
    }

    public function run(array $input): array
    {
        return [];
    }

    public function mode(): string
    {
        return 'frontend';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function frontendView(): ?string
    {
        return 'meeting-name-generator::meeting-name-generator';
    }

    public function rateLimitPerMinute(): int
    {
        return 60;
    }

    public function cacheTtlSeconds(): int
    {
        return 0;
    }

    public function sortWeight(): int
    {
        return 115;
    }
}
