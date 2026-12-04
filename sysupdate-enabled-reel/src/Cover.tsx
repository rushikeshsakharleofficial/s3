import React from 'react';
import {C, MONO, SANS, Bg, Cut, Terminal, Tag} from './theme';
export const Cover: React.FC = () => (
  <Bg>
    <div style={{position:'absolute', top:150, left:70, right:70, fontFamily:SANS, fontWeight:900, fontSize:150, lineHeight:.98, color:C.ink, letterSpacing:-5}}>
      WHO <span style={{background:C.teal, color:'#fff', padding:'0 18px', display:'inline-block', transform:'rotate(-2deg)'}}>ENABLED</span> THIS SERVICE?
    </div>
    <div style={{position:'absolute', top:880, left:90}}>
      <Terminal title="before" w={430} rot={-4}><div style={{fontSize:30}}>$ is-enabled</div><div style={{color:C.coral}}>disabled</div><div style={{color:C.coral}}>exit 1</div></Terminal>
    </div>
    <div style={{position:'absolute', top:1080, left:520}}>
      <Terminal title="after" w={470} rot={3}><div style={{fontSize:30}}>$ is-enabled</div><div style={{color:C.teal}}>enabled</div><div style={{color:C.teal}}>exit 0</div></Terminal>
    </div>
    <div style={{position:'absolute', bottom:150, left:0, right:0, textAlign:'center'}}><Tag size={44}>systemd 263-rc2 • illustrative</Tag></div>
    <div style={{position:'absolute', bottom:70, left:0, right:0, textAlign:'center', fontFamily:MONO, fontSize:36, color:C.ink}}>SysUpdate</div>
  </Bg>
);
