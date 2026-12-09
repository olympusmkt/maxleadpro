// Windows, macOS and Linux. Run from the project root. Uses an existing local video.
import {spawnSync} from 'node:child_process';
import fs from 'node:fs';import path from 'node:path';
const input=path.resolve(process.argv[2]||'source/video-master.mp4');
const destination=path.resolve(process.argv[3]||'public/frames-pratica');
const relativeOutput=path.relative(path.resolve('public'),destination);
if(relativeOutput.startsWith('..')||path.isAbsolute(relativeOutput)||!relativeOutput)throw Error('Choose a new subfolder inside public/.');
if(!fs.existsSync(input))throw Error('Video not found: '+input);
if(fs.existsSync(destination))throw Error('Output already exists. Choose a new output folder; existing work is preserved.');
function run(bin,args){const p=spawnSync(bin,args,{encoding:'utf8'});if(p.error)throw Error(bin+' is not available. Install FFmpeg and reopen the terminal.');if(p.status!==0)throw Error(p.stderr.slice(-2000));return p.stdout;}
const probe=JSON.parse(run('ffprobe',['-v','error','-show_format','-show_streams','-of','json',input]));
const duration=Number(probe.format.duration);if(!duration||duration>60)throw Error('Use a short video (up to 60 seconds).');
const count=360,fps=count/duration;fs.mkdirSync(destination,{recursive:true});
for(const variant of ['desktop','mobile']){
 const dir=path.join(destination,variant);fs.mkdirSync(dir);
 const filter=variant==='desktop'?`fps=${fps},scale=1600:-2`:`fps=${fps},crop=ih*9/16:ih:(iw-ow)/2:0,scale=576:1024`;
 run('ffmpeg',['-hide_banner','-loglevel','error','-i',input,'-vf',filter,'-frames:v',String(count),'-q:v','4','-start_number','0',path.join(dir,'frame_%04d.jpg')]);
 const files=fs.readdirSync(dir).filter(x=>x.endsWith('.jpg'));if(files.length!==count)throw Error('Expected 360 frames, got '+files.length);
}
const base='/'+path.relative(path.resolve('public'),destination).split(path.sep).join('/');
if(base.includes('..'))throw Error('Choose an output folder inside public/.');
fs.mkdirSync(path.join(destination,'keyframes'));
const keys=[];for(let i=0;i<6;i++){const name=`scene-${i+1}.jpg`;fs.copyFileSync(path.join(destination,'desktop',`frame_${String(i*60+30).padStart(4,'0')}.jpg`),path.join(destination,'keyframes',name));keys.push(base+'/keyframes/'+name);}
fs.copyFileSync(path.join(destination,'desktop','frame_0000.jpg'),path.join(destination,'poster.jpg'));
const video=probe.streams.find(s=>s.codec_type==='video');
const manifest={version:String(Date.now()),fps,desktop:{path:base+'/desktop/',pattern:'frame_{i}.jpg',pad:4,count,width:1600,height:Math.round(1600*video.height/video.width/2)*2},mobile:{path:base+'/mobile/',pattern:'frame_{i}.jpg',pad:4,count,width:576,height:1024},poster:base+'/poster.jpg',keyframes:keys};
fs.writeFileSync(path.join(destination,'manifest.json'),JSON.stringify(manifest,null,2));
console.log('Created 360 desktop + 360 mobile frames from ONE local video. No generation API used.');
console.log('Original frames preserved. Inspect the new frames before replacing public/frames.');
