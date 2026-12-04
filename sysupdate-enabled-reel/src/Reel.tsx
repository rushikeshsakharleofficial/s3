import React from 'react';
import {AbsoluteFill, Sequence, useCurrentFrame, interpolate} from 'remotion';
import {C, MONO, SANS, Bg, Cut, Terminal, Caption, Tag, Pop, Typed, useIn} from './theme';

const U = 'example.service';
const Tbl = {position:'absolute' as const, left:60, right:60};

const S1: React.FC = () => (
  <Bg>
    <div style={{...Tbl, top:120, display:'flex', justifyContent:'space-between', alignItems:'center'}}>
      <Tag bg={C.ink}>Same unit</Tag><Tag bg={C.coral}>Illustrative</Tag>
    </div>
    <Pop at={2} style={{...Tbl, top:230}}>
      <Terminal title="BEFORE" w={960} rot={-1.5}>
        <div style={{color:C.dim}}>$ systemctl is-enabled {U}</div>
        <div style={{color:C.coral}}>disabled</div>
        <div style={{color:C.coral, fontWeight:700}}>exit 1</div>
      </Terminal>
    </Pop>
    <Pop at={22} style={{...Tbl, top:700}}>
      <Terminal title="AFTER" w={960} rot={1.2}>
        <div style={{color:C.dim}}>$ systemctl is-enabled {U}</div>
        <div style={{color:C.teal}}>enabled</div>
        <div style={{color:C.teal, fontWeight:700}}>exit 0</div>
      </Terminal>
    </Pop>
    <div style={{...Tbl, top:1250}}><Caption at={40}>Nobody enabled it.<br/>So why is it <span style={{color:C.teal}}>green</span>?</Caption></div>
  </Bg>
);

const Line: React.FC<{on:boolean; color:string; children:React.ReactNode}> = ({on,color,children}) => (
  <div style={{background:on?color:'transparent', color:on?'#fff':C.paper, padding:'2px 14px', margin:'0 -14px', opacity:on?1:.55}}>{children}</div>
);
const S2: React.FC = () => {
  const f = useCurrentFrame();
  const after = f > 110;
  return (
    <Bg>
      <div style={{...Tbl, top:110}}><Caption at={0}>One check.<br/>One <span style={{color:C.teal}}>branch</span>.</Caption></div>
      <Pop at={10} style={{...Tbl, top:420}}>
        <Terminal title="check.sh" w={960} rot={-1}>
          <div style={{fontSize:34}}>
            <div>if systemctl is-enabled --quiet \</div>
            <div>&nbsp;&nbsp;&nbsp;{U}; then</div>
            <Line on={after} color={C.teal}>&nbsp;&nbsp;echo OK&nbsp;&nbsp;&nbsp;&nbsp;# exit 0</Line>
            <div>else</div>
            <Line on={!after} color={C.coral}>&nbsp;&nbsp;echo FAIL&nbsp;# exit 1</Line>
            <div>fi</div>
          </div>
        </Terminal>
      </Pop>
      <Pop at={30} style={{...Tbl, top:1000, textAlign:'center'}}>
        <div style={{fontFamily:MONO, fontSize:56, fontWeight:700, color:C.ink}}>
          <span style={{color:C.coral}}>disabled</span> → <span style={{color:C.teal}}>enabled</span>
        </div>
      </Pop>
      <Pop at={120} style={{...Tbl, top:1130, textAlign:'center'}}>
        <Cut bg={C.paper} rot={-1} style={{padding:0}}><div style={{padding:'34px 30px', fontFamily:SANS, fontWeight:900, fontSize:62, lineHeight:1.15}}>The <span style={{color:C.teal}}>answer</span> changed.<br/>Not the process.</div></Cut>
      </Pop>
      <Pop at={150} style={{...Tbl, top:1530, textAlign:'center'}}>
        <div style={{fontFamily:MONO, fontSize:42, color:C.ink}}>No start. No stop.</div>
      </Pop>
    </Bg>
  );
};

const S3: React.FC = () => {
  const f = useCurrentFrame();
  const glow = interpolate(f, [90,110], [0,1], {extrapolateLeft:'clamp', extrapolateRight:'clamp'});
  return (
    <Bg>
      <div style={{...Tbl, top:100, display:'flex', justifyContent:'center'}}><Tag bg={C.coral} size={36}>Illustrative • systemd 263-rc2</Tag></div>
      <div style={{...Tbl, top:200}}><Caption at={0}>The vendor already<br/>shipped a <span style={{color:C.teal}}>symlink</span></Caption></div>
      <Pop at={20} style={{...Tbl, top:560}}>
        <Terminal title="/usr/lib/systemd/system" w={960} rot={1}>
          <div style={{fontSize:31, lineHeight:1.7}}>
            <div style={{color:C.dim}}>/usr/lib/systemd/system/</div>
            <div style={{paddingLeft:24}}>multi-user.target.wants/</div>
            <div style={{paddingLeft:48, background:glow?C.teal:'transparent', color:glow?'#fff':C.paper, margin:'0 -14px', paddingRight:14}}>{U} → ../{U}</div>
          </div>
        </Terminal>
      </Pop>
      <Pop at={70} style={{...Tbl, top:1000}}>
        <Cut bg={C.paper} rot={-1.2}><div style={{padding:'30px 34px', fontFamily:SANS, fontWeight:800, fontSize:50, lineHeight:1.25}}>
          Link already there.<br/>For <u style={{textDecorationColor:C.teal, textDecorationThickness:8}}>certain</u> vendor-enabled units, <b style={{color:C.tealD}}>263</b> now reports it.
        </div></Cut>
      </Pop>
      <Pop at={170} style={{...Tbl, top:1420, display:'flex', gap:24}}>
        <Cut bg={C.cream2} style={{flex:1}} rot={-1}><div style={{padding:'22px', fontFamily:MONO, fontSize:34, textAlign:'center'}}>earlier<br/><b style={{color:C.coral}}>disabled · 1</b></div></Cut>
        <Cut bg={C.cream2} style={{flex:1}} rot={1}><div style={{padding:'22px', fontFamily:MONO, fontSize:34, textAlign:'center'}}>263-rc2<br/><b style={{color:C.teal}}>enabled · 0</b></div></Cut>
      </Pop>
      <Pop at={260} style={{...Tbl, top:1700, textAlign:'center', fontFamily:SANS, fontWeight:900, fontSize:48, color:C.ink}}>Not every unit. Check yours.</Pop>
    </Bg>
  );
};

const S4: React.FC = () => (
  <Bg>
    <div style={{...Tbl, top:110}}><Caption at={0}>Check your<br/><span style={{color:C.teal}}>version</span> first</Caption></div>
    <Pop at={10} style={{...Tbl, top:440}}>
      <Terminal title="read-only" w={960} rot={-1}>
        <div>$ <Typed text="systemctl --version" at={14}/><span style={{color:C.teal}}>▌</span></div>
      </Terminal>
    </Pop>
    <Pop at={40} style={{...Tbl, top:700, textAlign:'center'}}><Tag size={36}>read-only • changes nothing</Tag></Pop>
    <Pop at={80} style={{...Tbl, top:860, display:'flex', gap:24}}>
      <Cut bg={C.paper} rot={-1.5} style={{flex:1}}><div style={{padding:'30px 22px', textAlign:'center'}}>
        <div style={{fontFamily:SANS, fontWeight:900, fontSize:54, color:C.tealD}}>ENABLED</div>
        <div style={{fontFamily:SANS, fontSize:36, marginTop:10}}>starts at boot</div></div></Cut>
      <Cut bg={C.paper} rot={1.5} style={{flex:1}}><div style={{padding:'30px 22px', textAlign:'center'}}>
        <div style={{fontFamily:SANS, fontWeight:900, fontSize:54, color:C.coral}}>RUNNING</div>
        <div style={{fontFamily:SANS, fontSize:36, marginTop:10}}>active right now</div></div></Cut>
    </Pop>
    <Pop at={140} style={{...Tbl, top:1250}}>
      <Terminal title="runtime state" w={960} rot={1}>
        <div style={{fontSize:34}}>$ systemctl is-active</div><div style={{fontSize:34}}>&nbsp;&nbsp;{U}</div>
      </Terminal>
    </Pop>
    <Pop at={175} style={{...Tbl, top:1620, textAlign:'center', fontFamily:SANS, fontWeight:900, fontSize:56, color:C.ink}}>Runtime question?<br/>Ask <span style={{color:C.teal}}>is-active</span>.</Pop>
  </Bg>
);

const S5: React.FC = () => {
  const p = useIn(0, 16);
  return (
    <Bg>
      <div style={{position:'absolute', top:480, left:40, right:40, textAlign:'center', transform:`scale(${0.9+0.1*p})`, opacity:p}}>
        <Cut bg={C.ink} color={C.paper} shadow={C.teal}><div style={{padding:'70px 20px', fontFamily:SANS, fontWeight:900, fontSize:130, lineHeight:1.05, letterSpacing:-4}}>
          Enabled<br/><span style={{color:C.teal}}>≠</span><br/>Running.
        </div></Cut>
      </div>
      <Pop at={30} style={{...Tbl, top:1200, textAlign:'center', fontFamily:SANS, fontWeight:900, fontSize:62, color:C.ink}}>Save this before your<br/>next Linux upgrade.</Pop>
      <Pop at={50} style={{...Tbl, top:1500, textAlign:'center'}}><Tag size={40}>SysUpdate</Tag></Pop>
      <div style={{...Tbl, bottom:70, textAlign:'center', fontFamily:MONO, fontSize:26, color:C.ink}}>Source: systemd v263-rc2 release notes</div>
    </Bg>
  );
};

export const Reel: React.FC = () => (
  <AbsoluteFill>
    <Sequence from={0} durationInFrames={90}><S1/></Sequence>
    <Sequence from={90} durationInFrames={210}><S2/></Sequence>
    <Sequence from={300} durationInFrames={390}><S3/></Sequence>
    <Sequence from={690} durationInFrames={240}><S4/></Sequence>
    <Sequence from={930} durationInFrames={120}><S5/></Sequence>
  </AbsoluteFill>
);
