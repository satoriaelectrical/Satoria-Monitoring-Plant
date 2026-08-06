<?php

namespace App\Http\Controllers\api;

    use App\Models\CustomTableMachine;
    use Carbon\Carbon;
    use App\Console\Commands\telegramNotifierBatchAlarmATV;
    use Illuminate\Support\Facades\Cache;
    use Illuminate\Support\Facades\Log;
    use Illuminate\Support\Facades\Redis;
    use Psr\SimpleCache\InvalidArgumentException;

    class AutoClaveReceiverL2 {

        private string $atv_db_result = 'redis';

        private string $atv_db_data = 'redis';

        private function resetAutoclave($device): void
        {
            Cache::store($this->atv_db_data)->put($device, [
                'active' => false,
                'filling' => [
                    'active' => false,
                    'time' => 0,
                    'start' => '',
                    'end' => '',
                ],
                'heating' => [
                    'active' => false,
                    'time' => 0,
                    'start' => '',
                    'end' => '',
                ],
                'sterilization' => [
                    'active' => false,
                    'time' => 0,
                    'start' => '',
                    'end' => '',
                ],
                'cooling' => [
                    'active' => false,
                    'time' => 0,
                    'start' => '',
                    'end' => '',
                ],
                'drain' => [
                    'active' => false,
                    'time' => 0,
                    'start' => '',
                    'end' => '',
                ],
                'idName' => '',
                'start' => '',
                'end' => '',
                'last_stage' => '',
                'status' => '',
                'saveData' => false,
                'isAlarm' => false,
                'alarmNotify' => [],
                'isAlarmSaveData' => false,
                'alarmsActive'=>[],
            ]);
        }

        /**
         * @throws InvalidArgumentException
         */
        private function stageAutoclave($table, $device, string $stage): void
        {
            $cache = Cache::store($this->atv_db_data)->get($device);
            if ($table[$stage] == 1) {
                if ($cache[$stage]['active'] == false) {
                    $cache[$stage]['active'] = true;
                    $cache['last_stage'] = $stage;
                    $cache[$stage]['start'] = Carbon::now()->format('d/m/y H:i:s');
                } else {
                    $cache[$stage]['time'] = Carbon::createFromFormat('d/m/y H:i:s', $cache[$stage]['start'])->diffInSeconds(Carbon::now());
                }
            } elseif ($table[$stage] == 0) {
                if ($cache[$stage]['active'] == true) {
                    $cache[$stage]['active'] = false;
                    $cache[$stage]['end'] = Carbon::now()->format('d/m/y H:i:s');
                }
            }

            Cache::store($this->atv_db_data)->put($device, $cache);
            unset($cache);
        }

        /**
         * @throws InvalidArgumentException
         */
        public function autoclave(mixed $table, mixed $device): void
        {
            $requiredFields = [
                'start', 'end', 'filling', 'heating', 'sterilization', 'cooling', 'drain',
                'valvev1', 'valvev2', 'valvev3', 'valvev4', 'valvev5', 'valvev6', 'valvev7',
                'valvev8', 'valvev9', 'valvev10', 'valvev11', 'valvev12', 'valvev14', 'valvev15',
                'valvev16', 'valvev17',
            ];
            $missingFields = array_filter($requiredFields, fn (string $field) => ! array_key_exists($field, $table));
            if ($missingFields !== []) {
                Log::warning('Missing PLC field', [
                    'device' => $device,
                    'missing' => array_values($missingFields),
                ]);

                return;
            }

            if (! Cache::store($this->atv_db_data)->has($device)) {
                $this->resetAutoclave($device);
            }

            $caceh = Cache::store($this->atv_db_data)->get($device);
            if ($table['start'] == true && $caceh['active'] == true && $table['filling'] == 0 && $table['heating'] == 0 && $table['sterilization'] == 0 && $table['cooling'] == 0 && $table['drain'] == 0) {
                $model = new CustomTableMachine;
                $model->setTable($table['tableName']);
                $model->device = $table['device'];
                $model->reset = 1;

                if ($caceh['saveData'] == true) {
                    $data = Cache::store($this->atv_db_result)->get('saveData_'.$device.'_end');
                    $data['status'] = 'success';
                } else {
                    $data = Cache::store($this->atv_db_result)->get('saveData_'.$device);
                    $data['status'] = 'error';
                }

                $model->data = json_encode($data);
                $model->save();
                $this->resetAutoclave($device);
            }
            unset($caceh);
            //
            $caceh = Cache::store($this->atv_db_data)->get($device);
            if ($table['start'] == false && $caceh['active'] == false && $table['filling'] == 1 && $table['heating'] == 0 && $table['sterilization'] == 0 && $table['cooling'] == 0 && $table['drain'] == 0) {
                $caceh['active'] = true;
                $caceh['start'] = Carbon::now()->format('d/m/y H:i:s');
                $caceh['status'] = 'start';
                $idName = Carbon::now()->format('Y-m-d').'_'.substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 4).'_'.Carbon::now()->format('H-i-s');
                $caceh['idName'] = $idName;
            }
            Cache::store($this->atv_db_data)->put($device, $caceh);
            unset($caceh);
            // $table['asltdd121'] = true;

            $this->stageAutoclave($table, $device, 'filling');
            $this->stageAutoclave($table, $device, 'heating');
            $this->stageAutoclave($table, $device, 'sterilization');
            $this->stageAutoclave($table, $device, 'cooling');
            $this->stageAutoclave($table, $device, 'drain');
            //
            ////        Log::info((array)json_decode(Cache::store($this->atv_db)->get($device)));
            ////        Log::info($table);
            //
            $caceh = Cache::store($this->atv_db_data)->get($device);
            if ($table['end'] == 1) {
                $cacheData = Cache::store($this->atv_db_data)->get($device);
                if (empty($cacheData['end'])) {
                    $cacheData['end'] = Carbon::now()->format('d/m/y H:i:s');
                    $cacheData['saveData'] = true;
                    $cacheData['last_stage'] = 'end';
                    $cacheData['status'] = 'success';
                    Cache::store($this->atv_db_data)->put($device, $cacheData);
                }
            }
            unset($caceh);
            $caceh = Cache::store($this->atv_db_data)->get($device);
            $dataNeedSaveAndDisplay = [
                'idName' => $caceh['idName'],
                'start' => $caceh['start'],
                'end' => $caceh['end'],
                'active' => $caceh['active'],
                'status' => $caceh['status'],
                'last_stage' => $caceh['last_stage'],
                'v1' => $table['valvev1'],
                'v2' => $table['valvev2'],
                'v3' => $table['valvev3'],
                'v4' => $table['valvev4'],
                'v5' => $table['valvev5'],
                'v6' => $table['valvev6'],
                'v7' => $table['valvev7'],
                'v8' => $table['valvev8'],
                'v9' => $table['valvev9'],
                'v10' => $table['valvev10'],
                'v11' => $table['valvev11'],
                'v12' => $table['valvev12'],
                'v14' => $table['valvev14'],
                'v15' => $table['valvev15'],
                'v16' => $table['valvev16'],
                'v17' => $table['valvev17'],
                'wl' => $table['waterlevel'],
                'fdc' => $table['fdcontact'],
                'bdc' => $table['bdcontact'],
                'fdcfc' => $table['fdcartforwardbutton'],
                'ofdm' => $table['openfdmotor'],
                'cfdm' => $table['closefdmotor'],
                'obdm' => $table['openbdmotor'],
                'cbdm' => $table['closebdmotor'],
                'temp-t1' => $table['t1'],
                'temp-t2' => $table['t2'],
                'temp-t3' => $table['t3'],
                'temp-t4' => $table['t4'],
                'temp-t5' => $table['t5'],
                'temp-t6' => $table['t6'],
                'temp-th' => $table['th'],
                'temp-tm' => $table['tm'],
                'temp-tl' => $table['tl'],
                'pressure' => $table['pressure'],
                'proccess-p' => $table['start'],
                'proccess-f' => $caceh['filling']['active'],
                'proccess-ft' => $caceh['filling']['time'],
                'proccess-h' => $caceh['heating']['active'],
                'proccess-ht' => $caceh['heating']['time'],
                'proccess-s' => $caceh['sterilization']['active'],
                'proccess-st' => $caceh['sterilization']['time'],
                'proccess-c' => $caceh['cooling']['active'],
                'proccess-ct' => $caceh['cooling']['time'],
                'proccess-d' => $caceh['drain']['active'],
                'proccess-dt' => $caceh['drain']['time'],
                'proccess-e' => $table['end'],
            ];
            $indices = ['actol', 'acwpob', 'adcc', 'adop', 'aep', 'aepf', 'ahtol', 'ansd', 'aodth', 'apb', 'asltdd121', 'asltdd121c', 'asotld1235', 'asotld124'];
            $alarmsActive = [];
            foreach ($indices as $index) {
                $dataNeedSaveAndDisplay[$index] = $table[$index];
                if (isset($table[$index]) && $table[$index]) {
                    $alarmsActive[] = $index;
                }
            }
            if (count($alarmsActive) > 0) {
                $caceh['isAlarm'] = true;
                $caceh['alarmsActive'] = $alarmsActive;
                $caceh['isAlarmSaveData'] = true;
            } else {
                $caceh['isAlarmSaveData'] = false;
            }
            Cache::store($this->atv_db_data)->put($device, $caceh);
            $dataNeedSaveAndDisplay['activeAlarms'] = $alarmsActive;
            unset($caceh);
            event(new \App\Events\autoclaveBC($device, $dataNeedSaveAndDisplay));
            $caceh = Cache::store($this->atv_db_data)->get($device);
            if ($table['end'] == 1) {
                if ($caceh['end'] != '' && $table['end']) {
                    $dataNeedSaveAndDisplay['last_stage'] = 'end';
                    $dataNeedSaveAndDisplay['isAlarm'] = $caceh['isAlarm'];
                    Cache::store($this->atv_db_result)->put('saveData_'.$device.'_end', $dataNeedSaveAndDisplay);
                }
            } else {
                Cache::store($this->atv_db_result)->put('saveData_'.$device, $dataNeedSaveAndDisplay);
            }
            unset($caceh);

            defer(function () use ($table, $device, $indices) {
                // Created a closure to be used for saving
                $saveModel = function () use ($table, $device) {
                    $model = new CustomTableMachine;
                    $model->setTable($table['tableName']);
                    $model->device = $table['device'];
                    $model->data = json_encode(Cache::store($this->atv_db_result)->get('saveData_'.$device));
                    $model->reset = 0;
                    $model->save();
                };

                // Calculate the time difference
                $currentTimestamp = Carbon::now()->getTimestamp();
                $lastSavedTimestamp = Redis::get('lastSavedTimestamp_'.$device);
                $caceh = Cache::store($this->atv_db_data)->get($device);
                if ($caceh['active'] === true && ($caceh['end'] ?? '') === '') {
                    if ($lastSavedTimestamp === null) {
                        // If no saved data, save first and store current timestamp
                        $saveModel();
                        Redis::set('lastSavedTimestamp_'.$device, $currentTimestamp);
                    } else {
                        // If time difference is more than 5 seconds
                        if (($currentTimestamp - $lastSavedTimestamp) >= 60 || $caceh['isAlarmSaveData']) {
                            $saveModel();
                            Redis::set('lastSavedTimestamp_'.$device, $currentTimestamp);
                        }
                        foreach ($indices as $index) {
                            if($caceh['isAlarm'] && !in_array($index,$caceh['alarmNotify']) && in_array($index,$caceh['alarmsActive'])) {
                                // Log::info($caceh);
                                $caceh['alarmNotify'][] = $index;
                                Cache::store($this->atv_db_data)->put($device, $caceh);
                                // Log::info($caceh);
                                telegramNotifierBatchAlarmATV::sendAlarmNotification($caceh['idName'], $table['tableName']);
                            }
                        }
                    }
                }
                unset($caceh);
            });
        }
    }
