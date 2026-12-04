import React from 'react';
import {interpolate, useCurrentFrame, Easing} from 'remotion';
export const C = {cream:'#F4EBD9', cream2:'#EADFC6', ink:'#1B1F24', ink2:'#2A3038', teal:'#1FA39A', tealD:'#127A73', coral:'#E4572E', paper:'#FBF6EA', dim:'#8A93A0'};
export const MONO = '"DejaVu Sans Mono","Liberation Mono",Menlo,monospace';
export const SANS = '"DejaVu Sans","Liberation Sans",Helvetica,Arial,sans-serif';
export const useIn = (start:number, dur=14) => {
  const f = useCurrentFrame();
  return interpolate(f, [start, start+dur], [0,1], {extrapolateLeft:'clamp', extrapolateRight:'clamp', easing: Easing.out(Easing.cubic)});
};
export const Pop: React.FC<{at:number; children:React.ReactNode; style?:React.CSSProperties; rot?:number}> = ({at, children, style, rot=0}) => {
  const p = useIn(at, 12);
  return <div style={{opacity:p, transform:`translateY(${(1-p)*40}px) rotate(${rot}deg) scale(${0.94+0.06*p})`, ...style}}>{children}</div>;
};
// paper cutout: slightly uneven polygon + hard offset shadow
const EDGE = 'polygon(0.6% 1%, 33% 0, 66% 1.2%, 99.4% 0.2%, 100% 40%, 99% 99%, 62% 100%, 30% 99%, 0.4% 100%, 0 55%)';
export const Cut: React.FC<{bg?:string; color?:string; style?:React.CSSProperties; children?:React.ReactNode; rot?:number; shadow?:string}> = ({bg=C.paper, color=C.ink, style, children, rot=0, shadow=C.ink}) => (
  <div style={{position:'relative', transform:`rotate(${rot}deg)`, ...style}}>
    <div style={{position:'absolute', inset:0, background:shadow, clipPath:EDGE, transform:'translate(10px,12px)', opacity:.9}}/>
    <div style={{position:'relative', background:bg, color, clipPath:EDGE, width:'100%', height:'100%', boxSizing:'border-box'}}>{children}</div>
  </div>
);
export const Terminal: React.FC<{title:string; w:number; h?:number; rot?:number; children:React.ReactNode; style?:React.CSSProperties}> = ({title,w,h,rot=0,children,style}) => (
  <Cut bg={C.ink} color={C.paper} rot={rot} shadow={C.teal} style={{width:w, height:h, ...style}}>
    <div style={{padding:'18px 28px', background:C.ink2, display:'flex', gap:12, alignItems:'center', fontFamily:MONO, fontSize:28, color:C.dim}}>
      <i style={{width:18,height:18,borderRadius:9,background:C.coral}}/><i style={{width:18,height:18,borderRadius:9,background:'#E8B93C'}}/><i style={{width:18,height:18,borderRadius:9,background:C.teal}}/>
      <span style={{marginLeft:12}}>{title}</span>
    </div>
    <div style={{padding:'28px 34px', fontFamily:MONO, fontSize:38, lineHeight:1.5}}>{children}</div>
  </Cut>
);
export const Caption: React.FC<{at:number; children:React.ReactNode; hi?:string}> = ({at, children}) => (
  <Pop at={at} style={{fontFamily:SANS, fontWeight:900, fontSize:84, lineHeight:1.05, color:C.ink, letterSpacing:-2, textAlign:'center'}}>{children}</Pop>
);
export const Tag: React.FC<{children:React.ReactNode; bg?:string; color?:string; size?:number}> = ({children,bg=C.teal,color='#fff',size=34}) => (
  <span style={{display:'inline-block', background:bg, color, fontFamily:MONO, fontWeight:700, fontSize:size, padding:'8px 20px', transform:'rotate(-1.5deg)'}}>{children}</span>
);
export const Typed: React.FC<{text:string; at:number; cps?:number}> = ({text, at, cps=45}) => {
  const f = useCurrentFrame();
  const n = Math.max(0, Math.min(text.length, Math.floor((f-at)*cps/30)));
  return <>{text.slice(0,n)}</>;
};
export const Bg: React.FC<{children:React.ReactNode}> = ({children}) => (
  <div style={{position:'absolute', inset:0, background:C.cream, backgroundImage:`radial-gradient(${C.cream2} 2px, transparent 2px)`, backgroundSize:'44px 44px', overflow:'hidden'}}>{children}</div>
);
