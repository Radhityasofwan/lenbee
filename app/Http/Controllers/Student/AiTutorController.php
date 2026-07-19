<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AiConversation;
use App\Models\AiFeedback;
use App\Models\Assignment;
use App\Models\Material;
use App\Models\Program;
use App\Models\Schedule;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AiTutorController extends Controller
{
    protected GeminiService $gemini;

    public function __construct(GeminiService $gemini) { $this->gemini = $gemini; }

    private function requireFeature(string $feature): void
    {
        $user = Auth::user();
        if (!$user) return;
        // Get tenant via the user's tenant_id
        $tenant = $user->tenant;
        $enabled = $tenant?->settings['ai_features_enabled'] ?? [];
        if (!in_array($feature, $enabled)) {
            abort(403, 'Fitur AI Tutor dinonaktifkan oleh admin.');
        }
    }

    public function index(Request $request)
    {
        $user      = Auth::user();
        $programId = (int) $request->query('program_id', 0);
        $program   = null;
        $materials = collect();

        if ($programId) {
            $program   = Program::where('tenant_id', $user->tenant_id)->find($programId);
            $materials = Material::where('tenant_id', $user->tenant_id)->where('program_id', $programId)->orderBy('title')->get(['id', 'title']);
        }

        $programs  = Program::where('tenant_id', $user->tenant_id)->orderBy('title')->get(['id', 'title']);
        $history   = AiConversation::where('user_id', $user->id)->where('context', 'student_tutor')->latest('updated_at')->take(20)->get(['uuid','title','updated_at']);

        return view('student.ai.tutor', compact('user', 'programs', 'program', 'materials', 'history'));
    }

    public function materialsByProgram(Request $request)
    {
        $user      = Auth::user();
        $programId = (int) $request->query('program_id', 0);
        if (! $programId) return response()->json(['materials' => []]);
        $materials = Material::where('tenant_id', $user->tenant_id)->where('program_id', $programId)->orderBy('title')->get(['id', 'title']);
        return response()->json(['materials' => $materials]);
    }

    public function chat(Request $request)
    {
        $this->requireFeature('tutor_chat');
        $user = Auth::user();
        $validated = $request->validate([
            'message'         => ['required', 'string', 'max:4000'],
            'material_id'     => ['nullable', 'integer'],
            'program_id'      => ['nullable', 'integer'],
            'conversation_id' => ['nullable', 'string', 'max:36'],
        ]);
        $message        = $validated['message'];
        $materialId     = $validated['material_id'] ?? null;
        $programId      = $validated['program_id'] ?? null;
        $conversationId = $validated['conversation_id'] ?? null;

        // Context guard
        $g = strtolower(trim($message));
        foreach (['hack','crack','password','bitcoin','crypto','saham','game online','pacaran','film'] as $w) {
            if (str_contains($g, $w)) return response()->json(['success'=>true,'text'=>'🙅 Maaf, saya hanya membantu pertanyaan seputar **belajar & materi**.','model'=>'guard']);
        }

        // Ambil/buat conversation
        $conv = null;
        if ($conversationId) $conv = AiConversation::where('uuid', $conversationId)->where('user_id', $user->id)->first();
        if (! $conv) {
            $conv = AiConversation::create([
                'uuid' => (string) Str::uuid(), 'tenant_id' => $user->tenant_id, 'user_id' => $user->id,
                'title' => Str::limit(strip_tags($message), 80), 'context' => 'student_tutor',
            ]);
        }

        // Build messages
        $sys = $this->buildSystemPrompt($user) . "\n" . $this->buildStudentContext($user, $programId, $materialId);
        $matCtx = '';
        if ($materialId) {
            $m = Material::where('tenant_id', $user->tenant_id)->find($materialId);
            if ($m) { $d = strip_tags($m->description ?? $m->body ?? $m->content ?? ''); $matCtx = "\n📖 MATERI: \"{$m->title}\"\n".Str::limit($d,2500); }
        }
        $msgs   = [];
        $msgs[] = ['role'=>'user','text'=>$sys.$matCtx];
        $msgs[] = ['role'=>'model','text'=>'Halo! Aku AI Tutor kamu. Tanya apa saja ya! 😊'];
        $hist   = $conv->messages ?? [];
        foreach ($hist as $h) $msgs[] = ['role'=>$h['role'],'text'=>$h['text']];
        $msgs[] = ['role'=>'user','text'=>$message];

        $result = $this->gemini->chat($msgs, 'tutor_chat');

        $hist[] = ['role'=>'user','text'=>$message];
        if ($result['success'] && !empty($result['text'])) $hist[] = ['role'=>'model','text'=>$result['text']];
        try { if(count($hist)>40) $hist=array_slice($hist,-40); $conv->messages=$hist; $conv->title=Str::limit(strip_tags($message),80); $conv->save(); } catch(\Throwable){}

        return response()->json([
            'success' => $result['success'], 'text' => $result['text'] ?? null,
            'error' => $result['error'] ?? null, 'model' => $result['model'] ?? null,
            'conversation_id' => $conv->uuid,
        ]);
    }

    public function history(Request $request)
    {
        $list = AiConversation::where('user_id', Auth::id())->where('context', 'student_tutor')
            ->latest('updated_at')->take(20)->get(['uuid','title','updated_at']);
        return response()->json(['success'=>true,'data'=>$list]);
    }

    public function show($uuid)
    {
        $conv = AiConversation::where('uuid', $uuid)->where('user_id', Auth::id())->firstOrFail();
        return response()->json(['success'=>true,'data'=>['uuid'=>$conv->uuid,'title'=>$conv->title,'messages'=>$conv->messages??[]]]);
    }

    public function delete(Request $request, $uuid)
    {
        AiConversation::where('uuid', $uuid)->where('user_id', Auth::id())->delete();
        return response()->json(['success'=>true]);
    }

    public function dismissFeedback(Request $request, $feedbackId)
    {
        AiFeedback::where('id', $feedbackId)->where('student_id', Auth::id())->update(['dismissed_at'=>now()]);
        return response()->json(['success'=>true]);
    }

    // ==================== PROMPTS ====================

    protected function buildSystemPrompt($user): string
    {
        $n = $user->name ?? 'Siswa';
        return "Kamu AI Tutor LMS Lenbee. Nama siswa: {$n}.\n🎯 ATURAN: bantu pahami materi dgn bahasa sederhana+contoh nyata. JANGAN beri jawaban langsung untuk tugas—arahkan berpikir. HANYA jawab belajar & materi. ⚡HEMAT TOKEN: 1-3 kalimat, langsung inti. Pakai **tebal** utk kata kunci, bullet (-) utk list.";
    }

    protected function buildStudentContext($user, ?int $programId, ?int $materialId): string
    {
        $ctx = "📊 DATA BELAJAR:\n";
        $progs = DB::table('program_user')->where('user_id', $user->id)
            ->join('programs','programs.id','=','program_user.program_id')->where('programs.tenant_id', $user->tenant_id)
            ->select('programs.id','programs.title','programs.level')->get();
        $ctx .= "- Program: ".($progs->isNotEmpty()?$progs->map(fn($p)=>"\"{$p->title}\" ({$p->level})")->join(', '):'(belum terdaftar)')."\n";

        // SPECIFIC PROGRAM CONTEXT
        if ($programId) {
            $p = Program::find($programId);
            if ($p) {
                $mats = Material::where('program_id', $programId)->get(['title','level']);
                $asgs = Assignment::where('program_id', $programId)->get(['title','due_date']);
                $ctx .= "\n📘 PROGRAM DIPILIH: \"{$p->title}\" (level: {$p->level})\n";
                if ($mats->isNotEmpty()) $ctx .= "- Materi ({$mats->count()}): ".$mats->map(fn($m)=>"\"{$m->title}\"")->join(', ')."\n";
                if ($asgs->isNotEmpty()) $ctx .= "- Tugas ({$asgs->count()}): ".$asgs->map(fn($a)=>"\"{$a->title}\" (due: {$a->due_date})")->join(', ')."\n";
            }
        }

        // SPECIFIC MATERIAL CONTEXT
        if ($materialId) {
            $m = Material::find($materialId);
            if ($m) {
                $ctx .= "\n📖 MATERI DIPILIH: \"{$m->title}\"\n";
                if ($m->level) $ctx .= "- Level: {$m->level}\n";
                $content = strip_tags($m->content ?? $m->body ?? '');
                if ($content) $ctx .= "- Isi materi:\n".\Illuminate\Support\Str::limit($content, 3000)."\n";
            }
        }

        $done = Assignment::where('tenant_id',$user->tenant_id)->whereHas('submissions',fn($q)=>$q->where('student_id',$user->id)->whereNotNull('graded_at'))->count();
        $pend = Assignment::where('tenant_id',$user->tenant_id)->whereHas('submissions',fn($q)=>$q->where('student_id',$user->id)->whereNull('graded_at'))->count();
        $ctx .= "- Tugas: {$done} selesai, {$pend} pending\n";
        $ups = Schedule::where('tenant_id',$user->tenant_id)->where('start_time','>=',now())->whereHas('attendances',fn($q)=>$q->where('student_id',$user->id))->orderBy('start_time')->limit(3)->get(['title','start_time']);
        if($ups->isNotEmpty()) $ctx .= "- Jadwal: ".$ups->map(fn($s)=>"\"{$s->title}\" ({$s->start_time})")->join(', ')."\n";
        $sc = DB::table('scores')->where('student_id',$user->id)->orderByDesc('created_at')->limit(3)->pluck('score','subject');
        if($sc->isNotEmpty()) $ctx .= "- Nilai: ".$sc->map(fn($v,$k)=>"{$k}:{$v}")->join(', ')."\n";
        return $ctx;
    }
}
