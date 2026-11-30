import os, sys, json, numpy as np, soundfile as sf
LIB = os.environ.get('LIB', '/root/lemo-opuscar'); sys.path.insert(0, os.path.join(LIB, 'core/audio'))
import sfx; from sfx import SR
H = os.path.dirname(os.path.abspath(__file__)); TL = json.load(open(H + '/timeline.json')); DUR = TL['DUR']; C = TL['cues']
buf = np.zeros((int(DUR*SR), 2)); t = np.arange(len(buf))/SR
bed = (0.5*np.sin(2*np.pi*73.42*t)+0.25*np.sin(2*np.pi*146.8*t)) * 0.045 + sfx.lp(sfx.noise(DUR), 900)[:len(t)]*0.012
bed *= np.minimum(1, t/2) * np.minimum(1, (DUR-t)/2)
for i in range(2): buf[:, i] += bed
for k in np.arange(TL['intro'], TL['outro'], 0.5): sfx.add(buf, sfx.click(1.0, 0.4), k, 0.07, 0)
sfx.add(buf, sfx.whoosh(0.4, 0.7), 0.1, 0.3); sfx.add(buf, sfx.thump(1.0, 60), 0.6, 0.5)
for l in TL['lines']: sfx.add(buf, sfx.whoosh(0.15, 0.5), l['t0']-0.12, 0.18)
for n in ['slip','acct','src','cicd','secrets','backend','taken','nottaken','fix2']: sfx.add(buf, sfx.clack(1.0, 0.8), C[n], 0.3)
sfx.add(buf, sfx.thump(1.0, 55), C['records'], 0.8); sfx.add(buf, sfx.ding(0.8), C['fix1'], 0.35); sfx.add(buf, sfx.ding(0.8), C['outro']+0.9, 0.3)
sfx.add(buf, sfx.whoosh(0.35, 0.7), C['outro'], 0.3)
vo = np.zeros(len(buf))
for l in TL['lines']:
    w, sr = sf.read(f"{H}/voice/l{l['i']+1:02d}.wav"); a = int(l['t0']*SR)
    import soxr; w = soxr.resample(w, sr, SR); vo[a:a+len(w)] += w[:len(vo)-a]
vo = sfx.compress(vo)
env = np.convolve(np.abs(vo), np.ones(int(.15*SR))/int(.15*SR), 'same'); duck = 1-0.5*np.minimum(1, env/0.05)
for i in range(2): buf[:, i] *= duck
buf[:, 0] += vo*0.9; buf[:, 1] += vo*0.9
buf = np.tanh(buf*1.1)*0.9
sf.write(H+'/mix.wav', buf, SR); print('mix ok', round(DUR,1))
