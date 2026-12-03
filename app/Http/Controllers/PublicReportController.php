<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\MaintenanceSchedule;
use App\Models\Ticket;
use App\Models\TicketMedia;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class PublicReportController extends Controller
{
    public function home(Request $request)
    {
        $totalMachines = Machine::count();
        $activeMachines = Machine::where('status', 'aktif')->count();
        $openTicketsCount = Ticket::where('status', '!=', 'selesai')->count();

        $machines = Machine::orderBy('category')
            ->orderBy('name')
            ->get(['id', 'code', 'name', 'category', 'model', 'location']);

        return view('home', compact(
            'totalMachines',
            'activeMachines',
            'openTicketsCount',
            'machines'
        ));
    }

    public function create(Request $request)
    {
        if (auth()->check() && auth()->user()->isTeknisi()) {
            return redirect()->route('teknisi.laporan.create')
                ->with('error', 'Form lapor langsung hanya untuk karyawan selain teknisi. Silakan gunakan menu Buat Laporan Teknisi.');
        }

        $machines = Machine::orderBy('category')
            ->orderBy('name')
            ->get(['id', 'code', 'name', 'category', 'model', 'location']);

        $selectedMachine = null;
        if ($request->filled('mesin')) {
            $selectedMachine = Machine::find($request->query('mesin'));
        }

        return view('public.lapor', compact('machines', 'selectedMachine'));
    }

    public function store(Request $request)
    {
        if (auth()->check() && auth()->user()->isTeknisi()) {
            abort(403, 'Akses form lapor langsung hanya untuk karyawan selain teknisi.');
        }
        $d = $request->validate([
            'reporter_name'       => 'required|string|max:120',
            'reporter_department' => 'required|string|max:120',
            'reporter_contact'    => 'nullable|string|max:40',
            'reporter_notes'      => 'nullable|string|max:1000',
            'machine_id'          => 'nullable|integer',
            'machine_name'        => 'required|string|max:120',
            'machine_code'        => 'nullable|string|max:50',
            'location'            => 'nullable|string|max:120',
            'complaint'           => 'required|string|max:1000',
            'urgency'             => 'required|in:rendah,sedang,tinggi',
            'files.*'             => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4,mov|max:30720',
        ], [
            'reporter_name.required'       => 'Nama pelapor wajib diisi.',
            'reporter_department.required' => 'Bagian / divisi pelapor wajib diisi.',
            'machine_name.required'        => 'Nama mesin wajib diisi.',
            'complaint.required'           => 'Deskripsi keluhan kerusakan wajib diisi.',
            'urgency.required'             => 'Tingkat urgensi wajib dipilih.',
        ]);

        $machine = $this->resolveMachine(
            $d['machine_id'] ?? null,
            $d['machine_name'],
            $d['machine_code'] ?? null,
            $d['location'] ?? null
        );

        $ticket = Ticket::create([
            'code'                => Ticket::nextCode(),
            'machine_id'          => $machine->id,
            'reporter_id'         => null,
            'reporter_name'       => trim($d['reporter_name']),
            'reporter_department' => trim($d['reporter_department']),
            'reporter_contact'    => !empty($d['reporter_contact']) ? trim($d['reporter_contact']) : null,
            'reporter_notes'      => !empty($d['reporter_notes']) ? trim($d['reporter_notes']) : null,
            'source'              => 'homepage',
            'technician_id'       => null,
            'type'                => 'insiden',
            'complaint'           => trim($d['complaint']),
            'urgency'             => $d['urgency'],
            'status'              => 'dilaporkan',
            'due_at'              => null,
        ]);

        foreach ($request->file('files', []) as $file) {
            TicketMedia::create([
                'ticket_id' => $ticket->id,
                'phase'     => 'report',
                'kind'      => str_starts_with((string) $file->getMimeType(), 'video') ? 'video' : 'photo',
                'path'      => $file->store("tickets/{$ticket->code}", 'public'),
            ]);
        }

        $logDetail = "Laporan langsung dari Homepage oleh {$ticket->reporter_name} ({$ticket->reporter_department})";
        if ($ticket->reporter_notes) {
            $logDetail .= " — Keterangan: {$ticket->reporter_notes}";
        }
        $ticket->log('Dilaporkan (Publik)', $logDetail);
        $machine->update(['status' => 'dilaporkan']);

        WhatsAppService::broadcastToAllTechnicians($ticket);

        return redirect()->route('public.lapor.sukses', ['code' => $ticket->code]);
    }

    public function success(string $code)
    {
        $ticket = Ticket::with(['machine', 'media'])->where('code', strtoupper($code))->firstOrFail();
        return view('public.lapor-sukses', compact('ticket'));
    }

    protected function resolveMachine(?int $machineId, string $name, ?string $code = null, ?string $location = null): Machine
    {
        if ($machineId) {
            $found = Machine::find($machineId);
            if ($found) {
                return $found;
            }
        }

        $name = trim($name);
        $location = $location ? trim($location) : 'Area Operasional';

        if (!empty($code)) {
            $code = strtoupper(trim($code));
            $machine = Machine::where('code', $code)->first();
            if ($machine) {
                return $machine;
            }
        }

        $machine = Machine::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->first();
        if ($machine) {
            return $machine;
        }

        if (empty($code)) {
            $letters = strtoupper(preg_replace('/[^a-zA-Z0-9]/', '', $name));
            $prefix = 'MC-' . (substr($letters, 0, 3) ?: 'MSN');
            $count = Machine::where('code', 'like', "{$prefix}%")->count() + 1;
            $code = "{$prefix}-" . str_pad($count, 3, '0', STR_PAD_LEFT);
            while (Machine::where('code', $code)->exists()) {
                $count++;
                $code = "{$prefix}-" . str_pad($count, 3, '0', STR_PAD_LEFT);
            }
        }

        return Machine::create([
            'code'     => $code,
            'name'     => $name,
            'location' => $location,
            'status'   => 'dilaporkan',
        ]);
    }
}
