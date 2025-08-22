<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DemoController extends Controller
{
    function Demo1()
    {
        return "Hello I'm 1st demo";
    }
    // 2nd Redirect
    function Demo2()
    {
        return redirect("/demo3");
    }
    function Demo3()
    {
        return "Hello I'm 3rd demo";
    }
    // 3rd see picture
    function Demo4()
    {
        return response()->file("web.jpg");
    }
    // 4th file download
    function Demo5()
    {
        return response()->download("web.jpg");
    }
    // 5th URL passing
    function Demo6(Request $request)
    {
        $name = $request->name;
        $city = $request->city;
        $code = $request->code;

        return [$name, $city, $code];
    }
    // 6th Body Passing
    function Demo7(Request $request)
    {
        return $request->input();
    }
    // 7th Pick Whichever one
    function Demo8(Request $request)
    {
        return $request->input("Instructor_Name");
    }
    // 8th Header
    function Demo9(Request $request)
    {
        return $request->header();
    }
    // 9th Header Whichever one
    function Demo10(Request $request)
    {
        return $request->header("password");
    }
    // 10th Query Passing
    function Demo11(Request $request)
    {
        return $request->query();
    }
}
