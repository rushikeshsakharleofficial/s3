import os, sys, json, numpy as np, soundfile as sf, soxr
LIB = os.environ.get('LIB', '/root/lemo-opuscar')
sys.path.insert(0, os.path.join(LIB, 'core/audio'))
import sfx
from sfx import SR
HERE = os.path.dirname(os.path.abspath(__file__))
DUR = 44.0
buf = np.zeros((int(DUR * SR), 2))
ev = json.load(open(os.path.join(HERE, 'events.json')))['ev']
# bed: low D drone + room tone
t = np.arange(len(buf)) / SR
drone = 0.5*np.sin(2*np.pi*73.42*t) + 0.25*np.sin(2*np.pi*146.8*t) + 0.12*np.sin(2*np.pi*220.3*t)
drone *= 0.5 + 0.5*np.minimum(1, t/3)
room = sfx.lp(sfx.noise(DUR), 900) * 0.02
bed = (drone * 0.07 + room)
buf[:, 0] += bed[:len(buf)]; buf[:, 1] += bed[:len(buf)]
# silences: duck the bed 20-25 s to near-silence
d = np.ones(len(buf)); a, b = int(20*SR), int(25*SR); d[a:b] = 0.25
for i in range(2): buf[:, i] *= d
# pendulum tick every 0.5 s in 5-15 s
for k in np.arange(5.0, 15.0, 0.5): sfx.add(buf, sfx.click(1.0, 0.5), k, 0.18, 0)
# foley
for e in ev:
    tt, ty = e['t'], e['type']
    if ty == 'thump': sfx.add(buf, sfx.thump(1.0), tt, 0.5)
    elif ty == 'hit': sfx.add(buf, sfx.thump(1.0, 55), tt, 0.9)
    elif ty == 'key': sfx.add(buf, sfx.clack(1.0, 0.8), tt, 0.35)
    elif ty == 'paper': sfx.add(buf, sfx.whoosh(0.18, 0.5), tt, 0.25)
    elif ty == 'tick': sfx.add(buf, sfx.click(1.4, 0.7), tt, 0.3)
    elif ty == 'ping': sfx.add(buf, sfx.ding(0.7), tt, 0.25)
# voice
starts = {'l1': 0.3, 'l2': 5.2, 'l3': 15.2, 'l4': 25.4, 'l5': 29.0, 'l6': 36.0}
vo = np.zeros(len(buf))
for k, s in starts.items():
    w, sr = sf.read(os.path.join(HERE, 'voice', k + '.wav'))
    if w.ndim > 1: w = w.mean(1)
    if sr != SR: w = soxr.resample(w, sr, SR)
    i = int(s * SR); vo[i:i+len(w)] += w[:len(vo)-i]
vo = sfx.compress(vo)
# duck music under voice
env = np.convolve(np.abs(vo), np.ones(int(0.15*SR))/int(0.15*SR), 'same'); duck = 1 - 0.55*np.minimum(1, env/0.05)
for i in range(2): buf[:, i] *= duck
buf[:, 0] += vo*0.9; buf[:, 1] += vo*0.9
buf = np.tanh(buf * 1.1) * 0.9
os.makedirs(os.path.join(HERE, 'out'), exist_ok=True)
sf.write(os.path.join(HERE, 'out/mix.wav'), buf, SR)
print('mix ok', buf.shape)
