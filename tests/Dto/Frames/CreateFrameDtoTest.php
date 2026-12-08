<?php

use CodebarAg\Miro\Dto\Frames\CreateFrameDto;

it('serializes all fields to correct nested structure', function () {
    $dto = new CreateFrameDto(
        title: 'Sprint 1',
        fillColor: '#ffffff',
        positionX: 10.0,
        positionY: 20.0,
        positionOrigin: 'center',
        width: 800.0,
        height: 600.0,
        parentId: 'parent_frame_1',
    );

    expect($dto->toArray())->toBe([
        'data' => ['title' => 'Sprint 1'],
        'style' => ['fillColor' => '#ffffff'],
        'position' => ['x' => 10.0, 'y' => 20.0, 'origin' => 'center'],
        'geometry' => ['width' => 800.0, 'height' => 600.0],
        'parent' => ['id' => 'parent_frame_1'],
    ]);
});

it('omits null nested sections entirely', function () {
    expect((new CreateFrameDto(title: 'Sprint 1'))->toArray())->toBe([
        'data' => ['title' => 'Sprint 1'],
    ]);
});

it('builds each nested section on its own without touching the others', function () {
    $title = ['data' => ['title' => 'Sprint 1']];

    expect((new CreateFrameDto(title: 'Sprint 1', positionX: 1.0))->toArray())->toBe($title + ['position' => ['x' => 1.0]])
        ->and((new CreateFrameDto(title: 'Sprint 1', height: 300.0))->toArray())->toBe($title + ['geometry' => ['height' => 300.0]])
        ->and((new CreateFrameDto(title: 'Sprint 1', parentId: 'frame_9'))->toArray())->toBe($title + ['parent' => ['id' => 'frame_9']]);
});
