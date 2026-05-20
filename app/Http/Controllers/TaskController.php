<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $filters = [
            'search' => $request->search,
            'status' => $request->status,
        ];

        $query = Task::query();

        if ($request->filled('search')) {
            $query->where(function($q) use ($request){
                $q->where('title','like','%'.$request->search.'%')
                  ->orWhere('description','like','%'.$request->search.'%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status',$request->status);
        }

        $stats = [
            'total'=>Task::count(),
            'belum'=>Task::where('status','belum')->count(),
            'proses'=>Task::where('status','proses')->count(),
            'selesai'=>Task::where('status','selesai')->count(),
        ];

        $tasks = $query->paginate(10);

        return view(
            'tasks.index',
            compact('tasks','stats','filters')
        );
    }

    public function create()
    {
        return view('tasks.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'judul'=>'required',
            'status'=>'required',
            'file'=>'nullable|mimes:pdf,doc,docx,zip,jpg,png|max:5120'
        ]);

        $filePath=null;

        // upload file jika status selesai
        if(
            $request->status=="selesai"
            && $request->hasFile('file')
        )
        {
            $filePath=$request
            ->file('file')
            ->store(
                'tugas',
                'public'
            );
        }

        Task::create([
            'title'=>$request->judul,
            'description'=>$request->deskripsi,
            'status'=>$request->status,
            'kategori'=>$request->kategori,
            'prioritas'=>$request->prioritas,
            'tenggat'=>$request->tenggat,
            'file'=>$filePath
        ]);

        return redirect()
        ->route('tasks.index')
        ->with(
            'success',
            'Tugas berhasil ditambahkan'
        );
    }



    public function show(Task $task)
    {
        return view(
            'tasks.show',
            compact('task')
        );
    }


    public function edit(Task $task)
    {
        return view(
            'tasks.edit',
            compact('task')
        );
    }



    public function update(
        Request $request,
        Task $task
    )
    {
        $request->validate([
            'judul'=>'required',
            'status'=>'required',
            'file'=>'nullable|mimes:pdf,doc,docx,zip,jpg,png|max:5120'
        ]);

        $filePath=$task->file;

        if(
            $request->status=="selesai"
            && $request->hasFile('file')
        )
        {
            // hapus file lama
            if($task->file){
                Storage::disk('public')
                ->delete($task->file);
            }

            $filePath=$request
            ->file('file')
            ->store(
                'tugas',
                'public'
            );
        }

        $task->update([
            'title'=>$request->judul,
            'description'=>$request->deskripsi,
            'status'=>$request->status,
            'kategori'=>$request->kategori,
            'prioritas'=>$request->prioritas,
            'tenggat'=>$request->tenggat,
            'file'=>$filePath
        ]);

        return redirect()
        ->route('tasks.index')
        ->with(
            'success',
            'Tugas berhasil diperbarui'
        );
    }



    public function destroy(Task $task)
    {
        if($task->file){
            Storage::disk('public')
            ->delete($task->file);
        }

        $task->delete();

        return redirect()
        ->route('tasks.index')
        ->with(
            'success',
            'Tugas berhasil dihapus'
        );
    }
}