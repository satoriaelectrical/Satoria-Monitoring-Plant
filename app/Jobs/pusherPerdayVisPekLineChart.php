<?php

namespace App\Jobs;

use App\Events\visualInspectL2BC;
use App\Http\Controllers\Utils;
use App\Models\CustomTableMachine;
use App\Models\lineTableList;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class pusherPerdayVisPekLineChart implements ShouldQueue
{
    use Queueable;

    protected $model;

    /**
     * Create a new job instance.
     */
    public function __construct() {}

    private function speedbottlechangedchecker()
    {
        // Ambil data terbaru di mana reset = 0
        $mainData = $this->model->where('reset', 0)->latest()->first();

        // Ambil data khusus device 'VisualInspectReset'
        $speedData = $this->model->where('reset', 0)
            ->where('device', 'VisualInspectReset')
            ->latest()
            ->first();
        if (! $speedData) {
            $this->model->device = 'VisualInspectReset';
            $this->model->data = $mainData->data;
            $this->model->save();
        }

        $main = Utils::funToArray($mainData->data, true);
        $speed = Utils::funToArray($speedData->data, true);
        if ($main['speedbottlea'] != $speed['speedbottlea'] & $main['speedbottleb'] != $speed['speedbottleb']) {
            $this->model->device = 'VisualInspectReset';
            $this->model->data = $mainData->data;
            $this->model->save();
        }
        unset($main);
        unset($speedData);
        unset($speed);
        unset($mainData);
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->model = new CustomTableMachine;
        $this->model->setTable(lineTableList::findOrFail(1)->tableName);
        $this->speedbottlechangedchecker();
        $data = $this->model->whereTime('created_at', '>=', '05:59:00')
            ->whereTime('created_at', '<=', '06:01:00')->where('reset', 1)
            ->get();

        $dataChartDay = [];
        $timeChartDay = [];

        $olahData = $data->map(function ($item) use (&$dataChartDay, &$timeChartDay) {
            $data = Utils::funToArray($item->data);
            $data = $data['resetData'];
            $time = Carbon::parse($item->created_at);
            $dataChartDay['bottlea'][] = $data->bottlea;
            $dataChartDay['bottle'][] = $data->bottle;
            $dataChartDay['bottleb'][] = $data->bottleb;
            $dataChartDay['total'][] = $data->total;
            $timeChartDay[] = $time->format('d/m/y');
        });
        unset($data);
        unset($olahData);

        $data = $this->model->where('device', 'VisualInspectReset')->where('reset', 0)
            ->whereBetween('created_at', [Carbon::today()->addHours(6), Carbon::tomorrow()->addHours(6)])
            ->get();
        // Log::info($data);

        $dataChartHours = [];
        $timeChartHours = [];

        if ($data) {
            $olahData = $data->map(function ($item) use (&$dataChartHours, &$timeChartHours) {
                $data = Utils::funToArray($item->data);
                $time = Carbon::parse($item->created_at);
                $dataChartHours['sba'][] = $data['speedbottlea'];
                $dataChartHours['sbb'][] = $data['speedbottleb'];
                $dataChartHours['sb'][] = $data['speedbottle'];
                $timeChartHours[] = $time->format('H:i');
            });
        } else {
            $dataChartHours['sba'] = [200, 300, 200, 300];
            $dataChartHours['sbb'] = [200, 300, 200, 300];
            $dataChartHours['sb'] = [200, 300, 200, 300];
            $timeChartHours = ['fake', 'fake', 'fake', 'fakes'];
        }
        unset($data);
        unset($olahData);
        event(new visualInspectL2BC(
            [
                'dataDay' => $dataChartDay,
                'timeDay' => $timeChartDay,
                'bottleDay' => [
                    'min' => min($dataChartDay['bottle']) - 10000,
                    'max' => max($dataChartDay['bottle']) + 10000,
                ],
                'bottleaDay' => [
                    'min' => min($dataChartDay['bottlea']) - 10000,
                    'max' => max($dataChartDay['bottlea']) + 10000,
                ],
                'bottlebDay' => [
                    'min' => min($dataChartDay['bottleb']) - 100,
                    'max' => max($dataChartDay['bottleb']) + 1000,
                ],
                'totalDay' => [
                    'min' => min($dataChartDay['total']) - 100,
                    'max' => max($dataChartDay['total']) + 1000,
                ],
                'dataHours' => $dataChartHours,
                'timeHours' => $timeChartHours,
                'sba'=>[
                    'min' => min($dataChartHours['sba']) - 100,
                    'max' => max($dataChartHours['sba']) + 1000,
                ],
                'sbb'=>[
                    'min' => min($dataChartHours['sbb']) - 100,
                    'max' => max($dataChartHours['sbb']) + 1000,
                ],
                'sb'=>[
                    'min' => min($dataChartHours['sb']) - 100,
                    'max' => max($dataChartHours['sb']) + 1000,
                ]
            ],
            'visual-chart-day'
        ));
    }
}
