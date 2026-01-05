<?php

namespace App\Livewire;

use App\Models\Vacante;
use App\Notifications\NuevoCandidato;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;

class PostularVacante extends Component
{
    use WithFileUploads;
    public $cv;
    public $vacante;

    protected $rules = [
        'cv' => 'required|mimes:pdf'
    ];

    public function mount(Vacante $vacante)
    {
        $this->vacante = $vacante;
    }

    public function postularme()
    {
        $datos = $this->validate();

        // Verificar que no se halla postulado el usuario
        if(!$this->vacante->candidatos()->where('user_id', Auth::user()->id)) {
            // Almacenar el CV
            $cv = $this->cv->store('cv', 'public');
            $datos['cv'] = str_replace('cv/', '', $cv);


            // Crear el candidato relacionado a la vacante
            $this->vacante->candidatos()->create([
                'user_id' => Auth::user()->id,
                'cv' => $datos['cv']
            ]);

            // Crear notificacion y enviar el email
            $this->vacante->reclutador->notify(new NuevoCandidato($this->vacante->id, $this->vacante->titulo, Auth::user()->id ));

            // Mostrar el usuario un mensaje de ok
            session()->flash('mensaje', 'Se envio correctamente tu informacion, mucha suerte');
        } else {
            // Mostrar el usuario un mensaje de error
            session()->flash('error', 'Ya postulastes a esta vacante anteriormente');
        }

       

        return redirect()->back();
    }

    public function render()
    {
        return view('livewire.postular-vacante');
    }
}
