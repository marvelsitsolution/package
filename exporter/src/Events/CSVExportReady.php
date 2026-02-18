<?php

namespace SaiAshirwadInformatia\Exporter\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CSVExportReady implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public int $userId, public string $filename, public string $path)
    {
        //
    }

    public function broadcastOn()
    {
        return new Channel('csv-export-ready-' . $this->userId);
    }

    public function broadcastWith(): array
    {
        return ['path' => $this->path, 'filename' => $this->filename];
    }
}
