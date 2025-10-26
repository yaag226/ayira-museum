@extends('layouts.app')
@section('title', 'AYIRA - Vérifier votre email')
@section('content')
<div style="padding: 3rem 2rem; max-width: 600px; margin: 0 auto;">
    <h1 style="font-family: 'Cinzel', serif; font-size: 3rem; text-align: center; background: linear-gradient(135deg, var(--ayira-orange), var(--gold)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 2rem;">✉️ VÉRIFIER VOTRE EMAIL</h1>
    
    <div style="background: linear-gradient(145deg, rgba(26, 26, 26, 0.9), rgba(10, 10, 10, 0.9)); border: 2px solid var(--ayira-orange); border-radius: 15px; padding: 2.5rem;">
        
        @if ($errors->any())
        <div style="background: rgba(211, 47, 47, 0.1); border: 1px solid #d32f2f; border-radius: 8px; padding: 1rem; margin-bottom: 2rem; color: #ff7675;">
            <p style="margin: 0;"><strong>Erreur :</strong> {{ $errors->first() }}</p>
        </div>
        @endif

        @if (session('message'))
        <div style="background: rgba(76, 175, 80, 0.1); border: 1px solid #4caf50; border-radius: 8px; padding: 1rem; margin-bottom: 2rem; color: #81c784;">
            <p style="margin: 0;">{{ session('message') }}</p>
        </div>
        @endif

        <p style="color: rgba(255, 255, 255, 0.7); margin-bottom: 2rem; text-align: center; line-height: 1.6;">
            Un code de vérification a été envoyé à <strong style="color: var(--ayira-orange);">{{ session('email') }}</strong><br>
            Veuillez entrer le code à 6 chiffres reçu par email.
        </p>

        <form method="POST" action="{{ route('verify.submit') }}" id="verifyForm">
            @csrf
            
            <div style="margin-bottom: 2rem;">
                <label style="color: rgba(255, 255, 255, 0.8); display: block; margin-bottom: 1rem; font-weight: 600; text-align: center;">Code de vérification</label>
                <div style="display: flex; gap: 0.5rem; justify-content: center;">
                    @for ($i = 0; $i < 6; $i++)
                    <input 
                        type="text" 
                        class="code-input" 
                        maxlength="1" 
                        style="width: 50px; height: 50px; border-radius: 10px; border: 2px solid rgba(243, 156, 18, 0.3); background: rgba(26, 26, 26, 0.5); color: white; font-size: 1.5rem; text-align: center; font-weight: 600;" 
                        data-index="{{ $i }}"
                        inputmode="numeric"
                    >
                    @endfor
                </div>
                <input type="hidden" name="code" id="codeInput" value="">
            </div>

            <button type="submit" style="width: 100%; background: linear-gradient(135deg, var(--ayira-orange), var(--ayira-red)); color: white; padding: 1rem; border: none; border-radius: 25px; font-size: 1.2rem; cursor: pointer; font-weight: 600;">
                <i class="fas fa-check"></i> Vérifier le code
            </button>

            <p style="text-align: center; margin-top: 1.5rem; color: rgba(255, 255, 255, 0.6);">
                Vous n'avez pas reçu le code ? 
                <a href="javascript:resendCode()" style="color: var(--ayira-orange); text-decoration: none; font-weight: 600;">Renvoyer le code</a>
            </p>

            <p style="text-align: center; margin-top: 1rem; color: rgba(255, 255, 255, 0.6);">
                <a href="{{ route('register') }}" style="color: rgba(255, 255, 255, 0.6); text-decoration: none;">← Retour à l'inscription</a>
            </p>
        </form>
    </div>
</div>

<script>
const inputs = document.querySelectorAll('.code-input');
const codeInput = document.getElementById('codeInput');

// Gérer les entrées de code
inputs.forEach((input, index) => {
    input.addEventListener('input', (e) => {
        const value = e.target.value;
        
        // Accepter seulement les chiffres
        if (!/^[0-9]$/.test(value) && value !== '') {
            e.target.value = '';
            return;
        }
        
        // Passer au champ suivant
        if (value && index < inputs.length - 1) {
            inputs[index + 1].focus();
        }
        
        // Construire le code complet
        updateCode();
    });

    input.addEventListener('keydown', (e) => {
        // Retour arrière
        if (e.key === 'Backspace' && !e.target.value && index > 0) {
            inputs[index - 1].focus();
        }
    });

    input.addEventListener('paste', (e) => {
        e.preventDefault();
        const pastedData = e.clipboardData.getData('text');
        const digits = pastedData.replace(/\D/g, '').split('');
        
        digits.forEach((digit, i) => {
            if (index + i < inputs.length) {
                inputs[index + i].value = digit;
            }
        });
        
        updateCode();
        inputs[Math.min(index + digits.length, inputs.length - 1)].focus();
    });
});

function updateCode() {
    const code = Array.from(inputs).map(input => input.value).join('');
    codeInput.value = code;
}

function resendCode() {
    if (confirm('Un nouveau code sera envoyé à votre email. Continuer ?')) {
        fetch('{{ route('verify.resend') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                user_id: '{{ session('temp_user_id') }}'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message || 'Code renvoyé avec succès');
                // Réinitialiser les champs
                inputs.forEach(input => input.value = '');
                inputs[0].focus();
            } else {
                alert('Erreur: ' + (data.message || 'Impossible de renvoyer le code'));
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de l\'envoi du code');
        });
    }
}

// Focus sur le premier champ au chargement
window.addEventListener('load', () => {
    inputs[0].focus();
});
</script>

<style>
.code-input:focus {
    outline: none;
    border-color: var(--ayira-orange) !important;
    box-shadow: 0 0 10px rgba(243, 156, 18, 0.4);
    background: rgba(26, 26, 26, 0.8) !important;
}

.code-input::placeholder {
    color: rgba(255, 255, 255, 0.2);
}
</style>
@endsection