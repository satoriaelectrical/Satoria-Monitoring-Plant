<?php

namespace App\Http\Controllers;

use Detection\Exception\MobileDetectException;
use Detection\MobileDetect;
use Illuminate\Http\Request;

class Line1Controller extends Controller
{
    /**
     * @throws MobileDetectException
     */
    public function autoclave1img(){
        $detect = new MobileDetect();
        if (!$detect->isMobile()){
            return view('admin.line1.autoclave.desktop.imgautoclave');
        } else {
            return view('admin.line1.autoclave.mobile.imgautoclave');
        }
    }
    public function autoclave1statistics(){
        return view ('admin.line1.autoclave.autoclave');
    }
    /**
     * @throws MobileDetectException
     */
    public function blowing1img(){
        $detect = new MobileDetect();
        if (!$detect->isMobile()){
            return view('admin.line1.blowing.desktop.imgblowing');
        }
    }
    public function prefrom1imgmobile(){
        $detect = new MobileDetect();
        if ($detect->isMobile()){
            return view ('admin.line1.blowing.mobile.imgprefrom');
        }
    }
    
    public function blowing1imgmobile(){
        $detect = new MobileDetect();
        if ($detect->isMobile()){
            return view ('admin.line1.blowing.mobile.imgblowing');
        }
    }

    public function blowing1statistics(){
        return view ('admin.line1.blowing.blowing');
    }

     /**
     * @throws MobileDetectException
     */
    public function filling1img(){
        $detect = new MobileDetect();
        if (!$detect->isMobile()){
            return view('admin.line1.filling.desktop.imgfilling');
        } else {
            return view('admin.line1.filling.mobile.imgfilling');
        }
    }
    public function filling1statistics(){
        return view ('admin.line1.filling.filling');
    }
   /**
     * @throws MobileDetectException
     */
    public function visualinspek1img(){
        $detect = new MobileDetect();
        if (!$detect->isMobile()){
            return view('admin.line1.visualinspek.desktop.imgvisualinspek');
        } else {
            return view('admin.line1.visualinspek.mobile.imgvisualinspek');
        }
    }
    public function visualinspek1statistics(){
        return view ('admin.line1.visualinspek.visualinspek');
    }
    public function packaging1(){
        return view ('admin.line1.packaging.packaging');
    }

}
