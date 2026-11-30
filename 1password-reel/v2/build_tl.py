import json, subprocess, os, numpy as np, soundfile as sf
H = os.path.dirname(os.path.abspath(__file__)); SRC = os.path.join(H, '../voice_el'); V = os.path.join(H, 'voice')
TEMPO, GAP, INTRO, OUTRO = 1.07, 0.18, 2.4, 3.2
LINES = [
 ('R', "Wait, One Password got breached through one GitHub account? How?"),
 ('M', "One employee account. Imagine a society watchman who hands over keys to anyone holding a valid visitor slip."),
 ('R', "So the attacker just walked in? What did they reach?"),
 ('M', "Private source code. Then the build and release system."),
 ('R', "The build system? Why is that scarier than the code?"),
 ('M', "Because it holds powerful secrets. Reports say they pushed bad code to backend services, and those pulled customer records."),
 ('R', "Hmm. So the vaults are gone? Should everyone panic?"),
 ('M', "No. Vaults and recovery keys were not taken. Names, emails and public keys were."),
 ('R', "Okay, what can I do in five minutes on my own repos?"),
 ('M', "Swap long-lived tokens for short-lived tokens, and turn on two-factor authentication. Save this for your next deploy."),
]
out = []; t = INTRO
for i, (sp, tx) in enumerate(LINES):
    n = f'{i+1:02d}'
    subprocess.run(['ffmpeg','-y','-loglevel','error','-i',f'{SRC}/t{n}.wav','-af',f'atempo={TEMPO}','-ar','24000','-ac','1',f'{V}/l{n}.wav'],check=True)
    w, sr = sf.read(f'{V}/l{n}.wav'); d = len(w)/sr
    fr = int(d*30)+1; env = []
    for k in range(fr):
        seg = w[int(k/30*sr):int((k+1)/30*sr)]; env.append(float(np.sqrt(np.mean(seg**2))) if len(seg) else 0.0)
    p = max(np.percentile(env, 95), 1e-6); env = [round(min(1, e/p), 2) for e in env]
    out.append(dict(i=i, sp=sp, text=tx, t0=round(t,3), d=round(d,3), env=env)); t += d + GAP
end = out[-1]['t0'] + out[-1]['d']; ost = end + 0.25; DUR = round(ost + OUTRO, 2)
S = [l['t0'] for l in out]
cues = dict(  # name -> time
  intro_end=INTRO, outro=ost,
  acct=S[2]+0.1, src=S[3]+0.2, cicd=S[3]+1.7, secrets=S[5]+0.2, backend=S[5]+4.2, records=S[5]+6.3,
  taken=S[7]+0.1, nottaken=S[7]+3.0, fix1=S[9]+0.8, fix2=S[9]+4.2, save=S[9]+6.4, slip=S[1]+0.3, keys=S[1]+3.6)
json.dump(dict(lines=out, DUR=DUR, intro=INTRO, outro=ost, cues=cues), open(os.path.join(H,'timeline.json'),'w'))
open(os.path.join(H,'timeline.js'),'w').write('window.TL='+open(os.path.join(H,'timeline.json')).read()+';')
def f(x): return "%02d:%02d:%02d,%03d"%(x//3600,x%3600//60,x%60,round((x%1)*1000))
open(os.path.join(H,'subtitles_en.srt'),'w').write("\n".join(f"{i+1}\n{f(l['t0'])} --> {f(l['t0']+l['d']+0.1)}\n{l['text']}\n" for i,l in enumerate(out)))
print('DUR', DUR, 'lines end', round(end,1))
