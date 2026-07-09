<?php

namespace App\Http\Controllers;

use App\Models\CustomTableMachine;
use App\Models\lineTableList;
use Detection\Exception\MobileDetectException;
use Detection\MobileDetect;

class Line2Controller extends Controller
{

    /**
     * @throws MobileDetectException
     */
    public function ahu1022img()
    {
        $detect = new MobileDetect;
        if (! $detect->isMobile()) {
            return view('admin.line2.ahu.desktop.imgahu102');
        } else {
            return view('admin.line2.ahu.mobile.imgahu102');
        }
    }

    /**
     * @throws MobileDetectException
     */
    public function ahu1032img()
    {
        $detect = new MobileDetect;
        if (! $detect->isMobile()) {
            return view('admin.line2.ahu.desktop.imgahu103');
        } else {
            return view('admin.line2.ahu.mobile.imgahu103');
        }
    }

    public function ahu2statistics()
    {
        return view('admin.line2.ahu.statistic');
    }

    /**
     * @throws MobileDetectException
     */
    public function autoclavea2img()
    {
        $detect = new MobileDetect;
        if (! $detect->isMobile()) {
            return view('admin.line2.autoclave.desktop.imgautoclavea');
        } else {
            return view('admin.line2.autoclave.mobile.imgautoclavea');
        }
    }

    /**
     * @throws MobileDetectException
     */
    public function autoclaveb2img()
    {
        $detect = new MobileDetect;
        if (! $detect->isMobile()) {
            return view('admin.line2.autoclave.desktop.imgautoclaveb');
        } else {
            return view('admin.line2.autoclave.mobile.imgautoclaveb');
        }
    }

    public function autoclave2statistics()
    {
        return view('admin.line2.autoclave.autoclave');
    }

    /**
     * @throws MobileDetectException
     */
    public function blowing2img()
    {
        $detect = new MobileDetect;
        if (! $detect->isMobile()) {
            return view('admin.line2.blowing.desktop.imgblowing');
        }
    }

    public function prefrom2imgmobile()
    {
        $detect = new MobileDetect;
        if ($detect->isMobile()) {
            return view('admin.line2.blowing.mobile.imgprefrom');
        }
    }

    public function blowing2imgmobile()
    {
        $detect = new MobileDetect;
        if ($detect->isMobile()) {
            return view('admin.line2.blowing.mobile.imgblowing');
        }
    }

    public function blowing2statistics()
    {
        return view('admin.line2.blowing.blowing');
    }

    /**
     * @throws MobileDetectException
     */
    public function filling2img()
    {
        $detect = new MobileDetect;
        if (! $detect->isMobile()) {
            return view('admin.line2.filling.desktop.imgfilling');
        } else {
            return view('admin.line2.filling.mobile.imgfilling');
        }
    }

    public function filling2statistics()
    {
        return view('admin.line2.filling.filling');
    }

    /**
     * @throws MobileDetectException
     */
    public function visualinspek2img()
    {
        $detect = new MobileDetect;
        if (! $detect->isMobile()) {
            return view('admin.line2.visualinspek.desktop.imgvisualinspek');
        } else {
            return view('admin.line2.visualinspek.mobile.imgvisualinspek');
        }
    }

    public function visualinspek2statistics()
    {
        return view('admin.line2.visualinspek.visualinspek');
    }

    public function packaging2()
    {
        return view('admin.line2.packaging.packaging');
    }

    public function statisticsA()
    {
        $atv = 'A';
        $tableName = lineTableList::where('device', 'autoclave'.strtolower($atv))->first();
        $tableName = (string) $tableName->tableName;
        $model = new CustomTableMachine;
        $model->setTable($tableName);

        $dat = $model->where('reset', true)->get();
        $running = $dat->map(function ($item) {
            $data = Utils::funToArray($item->data);
            $list['idName'] = $data['idName'];
            $list['idData'] = $item->id;
            $list['start'] = $data['start'];
            $list['end'] = $data['end'];
            $list['status'] = $data['status'];
            $list['last_stage'] = $data['last_stage'];
            $list['alarm'] = $data['isAlarm'] ?? false;

            return $list;
        });
        $config = [
            'atv' => $atv,
            'tableName'=>$tableName,
            'selectItemList' => $running,
        ];

        return view('admin.line2.autoclave.statistics', ['config' => $config]);
    }

    public function statisticsB()
    {
        $atv = 'B';
        $tableName = lineTableList::where('device', 'autoclave'.strtolower($atv))->first();
        $tableName = (string) $tableName->tableName;
        $model = new CustomTableMachine;
        $model->setTable($tableName);

        $dat = $model->where('reset', true)->get();
        $running = $dat->map(function ($item) {
            $data = Utils::funToArray($item->data);
            $list['idName'] = $data['idName'];
            $list['idData'] = $item->id;
            $list['start'] = $data['start'];
            $list['end'] = $data['end'];
            $list['status'] = $data['status'];
            $list['last_stage'] = $data['last_stage'];
            $list['alarm'] = $data['isAlarm'] ?? false;

            return $list;
        });
        $config = [
            'atv' => $atv,
            'tableName'=>$tableName,
            'selectItemList' => $running,
        ];

        return view('admin.line2.autoclave.statistics', ['config' => $config]);
    }
}
