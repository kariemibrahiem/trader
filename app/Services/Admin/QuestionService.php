<?php

namespace App\Services\Admin;

use App\Models\Question as ObjModel;
use App\Models\Quiz;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;

class QuestionService extends BaseService
{
    protected string $folder = 'content/question';
    protected string $route = 'questions';

    public function __construct(protected  ObjModel $objModel , protected  Quiz $quiz)
    {
        parent::__construct($objModel);
    }

    public function index( $request)
    {
        $quizId = $request->quiz_id ?? null;

        $questions = $this->objModel
            ->when($quizId, fn($q) => $q->where('quiz_id', $quizId))
            ->get();

        return view($this->folder.'/index', [
            'createRoute' => route($this->route.'.create'),
            'questions' => $questions,
            'route' => $this->route,
            'quiz_id' => $quizId,
        ]);
    }





    public function create()
    {
        return view("{$this->folder}.partials.create", [
            'storeRoute' => route("{$this->route}.store"),
            'route' => $this->route,
            'quizes' => $this->quiz->get()
        ]);
    }

    public function store( $data)
    {
        try {
            $this->createData($data);
            return redirect()->route("{$this->route}.index")
                ->with(['success' => trns('The operation was successful.')]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with(['error' => trns('An error occurred.') . ' ' . $e->getMessage()])
                ->withInput();
        }
    }

    public function edit($obj)
    {

        return view("{$this->folder}.partials.edit", [
            'obj' => $obj,
            'route' => $this->route,
            'updateRoute' => route("{$this->route}.update", $obj->id),
            'quizes' => $this->quiz->get()
        ]);
    }

    public function update( $data, $id)
    {

        $obj = $this->objModel->find($id);
        try {
            $obj->update($data);
            return redirect()->route("{$this->route}.index")
                ->with(['success' => trns('The operation was successful.')]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with(['error' => trns('An error occurred.') . ' ' . $e->getMessage()])
                ->withInput();
        }
    }
}