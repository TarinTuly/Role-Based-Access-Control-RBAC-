<?php
namespace App\Http\Controllers\Admin;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\SelfCoder\FileManager;
use Illuminate\Validation\Rule;
use Hash;
use \stdClass;
use App\Models\Slot;


class SlotController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:slot-view|slot-create|slot-update|slot-delete', ['only' => ['index']]);
        $this->middleware('permission:slot-create', ['only' => ['create','store']]);
        $this->middleware('permission:slot-update', ['only' => ['edit','update']]);
        $this->middleware('permission:slot-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $page_title = 'Slot';
        $info=new stdClass();
        $info->title = 'Slots';
        $info->first_button_title = 'Add Slot';
        $info->first_button_route = 'admin.slots.create';
        $info->route_index = 'admin.slots.index';
        $info->description = 'These all are Slots';


        $with_data=[];

        $data = Slot::query();

        

        

        $data =$data->orderBy('id', 'DESC');
        $data =$data->get();

        return view('admin.slots.index', compact('page_title', 'data', 'info'))->with($with_data);
        
    }


    public function create()
    {
        $page_title = 'Slot Create';
        $info=new stdClass();
        $info->title = 'Slots';
        $info->first_button_title = 'All Slot';
        $info->first_button_route = 'admin.slots.index';
        $info->form_route = 'admin.slots.store';

        return view('admin.slots.create',compact('page_title','info'));
    }

    public function store(Request $request)
    {
        
        $validation_rules=[
            'date' => 'required|date',
                    
            'from' => 'required|date_format:H:i',
                    
            'to' => 'required|date_format:H:i',
                    
            'is_booked' => 'required|boolean',
                    
            'is_active' => 'required|boolean',
                    
            'doctor_id' => 'nullable|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row =new Slot;
        
        $row->date = $request->date;
        
        $row->from = $request->from;
        
        $row->to = $request->to;
        
        $row->doctor_id = $request->doctor_id;
        
            $row->is_booked=$request->is_booked? 1:0;
        
            $row->is_active=$request->is_active? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.slots.index')
        ->with('success','Slot created successfully!');
    }

    public function show($id)
    {
        
        $page_title = 'Slot Details';
        $info = new stdClass();
        $info->title = 'Slots Details';
        $info->first_button_title = 'Edit Slot';
        $info->first_button_route = 'admin.slots.edit';
        $info->second_button_title = 'All Slot';
        $info->second_button_route = 'admin.slots.index';
        $info->description = '';


        $data = Slot::findOrFail($id);


        return view('admin.slots.show', compact('page_title', 'info', 'data'))->with('id', $id);
    }

    public function edit($id)
    {
        $page_title = 'Slot Edit';
        $info=new stdClass();
        $info->title = 'Slots';
        $info->first_button_title = 'Add Slot';
        $info->first_button_route = 'admin.slots.create';
        $info->second_button_title = 'All Slot';
        $info->second_button_route = 'admin.slots.index';
        $info->form_route = 'admin.slots.update';
        $info->route_destroy = 'admin.slots.destroy';

        $data=Slot::where('id',$id)->first();

        return view('admin.slots.edit',compact('page_title','info','data'))->with('id',$id);
    }

    public function update(Request $request, $id)
    {
        
        $validation_rules=[
            'date' => 'required|date',
                    
            'from' => 'required|date_format:H:i',
                    
            'to' => 'required|date_format:H:i',
                    
            'is_booked' => 'required|boolean',
                    
            'is_active' => 'required|boolean',
                    
            'doctor_id' => 'nullable|integer',
                    
        ];
        $this->validate($request, $validation_rules);
        $row = Slot::find($id);    
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        $row->date=$request->date;
        
        $row->from=$request->from;
        
        $row->to=$request->to;
        
        $row->doctor_id=$request->doctor_id;
        
            $row->is_booked=$request->is_booked? 1:0;
        
            $row->is_active=$request->is_active? 1:0;
        
        $row->save();
        
        return redirect()->route('admin.slots.show',$id)
        ->with('success','Slot updated successfully!');
    }

    public function destroy($id)
    {
        
        $row=Slot::where('id',$id)->first();
        
        if($row==null || $row=='')
        {
            return back()->with('warning','Id not Found');
        }
        
        
        
        $row->delete();
        
        return redirect()->route('admin.slots.index')
        ->with('success','Slot deleted successfully!');
    }
}