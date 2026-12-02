#!/usr/bin/env python3
"""CLUB source package rollout: preserve leads, database, compose and previous assets."""
import datetime, fcntl, hashlib, json, os, pathlib, shutil, subprocess, sys, tarfile, urllib.request, urllib.parse, html, re
os.umask(0o077)
R=pathlib.Path('/srv/workspaces/jakawi/club/pioneer-launch-offer')
P=pathlib.Path('/opt/sites/jakawi.club')
W=pathlib.Path('/srv/workspaces/jakawi/club/pioneer-launch-evidence')
PACKAGE=pathlib.Path('/srv/workspaces/jakawi/club/package-pioneer-launch-offer')
BASE='bd1a563f174193104d789895c164b2fb45bf0681'
def run(args,data=None):
 # Git publishes readable source in the bind mount; evidence keeps the private umask.
 p=subprocess.run(args,input=data,stdout=subprocess.PIPE,stderr=subprocess.PIPE,umask=0o022 if args[0]=='git' else -1)
 if p.returncode:
  (W/'last-error.private.log').write_bytes(p.stdout+p.stderr)
  raise RuntimeError('Release command failed; see private evidence log')
 return p.stdout
def git(root,*args):return run(['git','-C',str(root),*args]).decode().strip()
def read(name):return json.loads((W/name).read_text())
def save(name,data):(W/name).write_text(json.dumps(data,indent=2)+'\n')
def digest(path):return hashlib.sha256(path.read_bytes()).hexdigest()
def compose(*args):return ['docker','compose','--project-directory',str(P),'-f',str(P/'compose.yaml'),*args]
def cache():
 for command in ['route:cache','view:cache']:
  run(compose('exec','-T','--user','www-data','app','php','-d','memory_limit=128M','artisan',command))
 run(compose('restart','app'))
def snapshot():return json.loads(run(['docker','exec','--user','www-data','-i','jakawi-club-app','php'],(R/'scripts/admin-live-snapshot.php').read_bytes()))
def guard():
 assert 'PASS:' in (W/'tests.log').read_text()
 assert json.loads((W/'browser.json').read_text())['result']=='PASS'
 assert not git(R,'status','--porcelain'), 'Commit source first'
 remote=git(R,'ls-remote','origin','refs/heads/main').split()[0]
 assert remote in [BASE,git(R,'rev-parse','HEAD')]
 release=json.loads((PACKAGE/'release.json').read_text())
 assert release['sha']==git(R,'rev-parse','HEAD')
 for file,sha in release['archives_sha256'].items():assert digest(PACKAGE/file)==sha
 assert digest(R/'app/public/build-next/manifest.json')==release['manifest_sha256']
 return release
def prepare():
 release=guard();assert not (W/'release.json').exists(), 'Already prepared; do not duplicate'
 assert git(P,'rev-parse','HEAD')==BASE
 assert git(P,'status','--porcelain')=='M compose.yaml', 'Preserve the existing local Compose modification only'
 backup=pathlib.Path('/srv/sites/jakawi.club')/('rollback-pioneer-launch-offer-'+datetime.datetime.now(datetime.timezone.utc).strftime('%Y%m%dT%H%M%SZ'))
 backup.mkdir(mode=0o700)
 shutil.copy2(P/'app/public/build/manifest.json',backup/'manifest.json')
 shutil.copy2(P/'compose.yaml',backup/'compose.yaml')
 save('before.json',snapshot())
 save('release.json',{'revision':release['sha'],'previous_sha':BASE,'backup':str(backup),'compose_sha256':digest(P/'compose.yaml')})
 run(compose('config','--quiet'))
 print('CLUB rollback ready: '+str(backup))
def deploy():
 release=guard();data=read('release.json');assert git(P,'rev-parse','HEAD')==BASE, 'Runtime changed; do not duplicate rollout'
 assert digest(P/'compose.yaml')==data['compose_sha256']
 run(['git','-C',str(P),'fetch','/srv/repos/jakawi.club',release['sha']])
 run(['git','-C',str(P),'merge-base','--is-ancestor',BASE,release['sha']])
 assets=PACKAGE/'extracted-frontend';assets.mkdir(exist_ok=False)
 with tarfile.open(PACKAGE/'frontend.tar') as archive:archive.extractall(assets,filter='data')
 build=assets/'app/public/build-next';assert digest(build/'manifest.json')==release['manifest_sha256']
 for file in build.rglob('*'):
  if not file.is_file() or file.name=='manifest.json':continue
  target=P/'app/public/build'/file.relative_to(build);target.parent.mkdir(parents=True,exist_ok=True);os.chmod(target.parent,0o755)
  if target.exists():assert target.read_bytes()==file.read_bytes()
  else:shutil.copyfile(file,target);os.chmod(target,0o644)
 run(['git','-C',str(P),'switch','--detach',release['sha']])
 temp=P/'app/public/build/manifest.membership-next.json';shutil.copyfile(build/'manifest.json',temp);os.chmod(temp,0o644);os.replace(temp,P/'app/public/build/manifest.json')
 cache();assert digest(P/'compose.yaml')==data['compose_sha256']
 print('CLUB Pionero deployed: '+release['sha'])
def page(path):
 with urllib.request.urlopen('https://jakawi.club'+path,timeout=20) as response:
  body=response.read().decode();assert response.status==200
 match=re.search(r'<script\b[^>]*data-page="app"[^>]*>(.*?)</script>',body,re.S)
 if match:return json.loads(match.group(1))
 match=re.search(r'data-page="([^"]+)"',body);assert match, 'Inertia page missing'
 return json.loads(html.unescape(match.group(1)))
def verify():
 release=guard();data=read('release.json');assert git(P,'rev-parse','HEAD')==data['revision']
 assert digest(P/'compose.yaml')==data['compose_sha256']
 assert snapshot()==read('before.json'), 'Historical leads, purchases or commissions changed'
 home=page('/');assert home['component']=='Welcome'
 membership=page('/membresia');assert membership['component']=='MembershipSales'
 offer=membership['props']['membership_offer'];assert offer['currency']=='BOB' and offer['duration_months']==15 and offer['enabled'] and offer['eligible_product_count']>100
 url=urllib.parse.urlsplit(membership['props']['membership_checkout_url']);assert url.netloc=='jakawi.com' and url.path=='/membresia/checkout' and urllib.parse.parse_qs(url.query)['oferta']==['pioneer']
 class NoRedirect(urllib.request.HTTPRedirectHandler):
  def redirect_request(self,*args,**kwargs):return None
 try:urllib.request.build_opener(NoRedirect).open('https://jakawi.club/activar?utm_source=release-check',timeout=20)
 except urllib.error.HTTPError as response:
  assert response.code in [302,303,409]
  location=response.headers.get('Location') or response.headers.get('X-Inertia-Location');target=urllib.parse.urlsplit(location)
  assert target.netloc=='jakawi.com' and target.path=='/membresia/checkout'
  assert urllib.parse.parse_qs(target.query)['utm_source']==['release-check']
 else:raise AssertionError('Expected checkout handoff')
 with urllib.request.urlopen('https://jakawi.club/up',timeout=20) as response:assert response.status==200
 assert digest(P/'app/public/build/manifest.json')==release['manifest_sha256']
 assert snapshot()==read('before.json')
 save('LIVE.json',{'result':'PASS',**data,'public_checks':['/','/membresia','/activar','/up'],'historical_records_unchanged':True,'bank_tests':False})
 print('CLUB LIVE verified; webinar and leads preserved')
def promote():
 assert read('LIVE.json')['result']=='PASS';guard();git(R,'push','origin','HEAD:refs/heads/main')
 assert git(R,'ls-remote','origin','refs/heads/main').split()[0]==git(R,'rev-parse','HEAD')
 print('CLUB main promoted: '+git(R,'rev-parse','HEAD'))
def rollback():
 data=read('release.json');backup=pathlib.Path(data['backup'])
 assert digest(P/'compose.yaml')==data['compose_sha256']
 run(['git','-C',str(P),'switch','--detach',data['previous_sha']])
 temp=P/'app/public/build/manifest.membership-rollback.json';shutil.copyfile(backup/'manifest.json',temp);os.chmod(temp,0o644);os.replace(temp,P/'app/public/build/manifest.json')
 cache();print('CLUB rollback complete; database and historical assets retained')
if __name__=='__main__':
 W.mkdir(exist_ok=True)
 with (W/'release.lock').open('a') as lock:
  fcntl.flock(lock,fcntl.LOCK_EX|fcntl.LOCK_NB);globals()[sys.argv[1]]()
