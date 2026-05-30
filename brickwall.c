#include <stdio.h>
#include <string.h>
#include <ctype.h>

#define maxn 25
#define maxb 700
#define inf 1000000000

int main(){
int N; if(scanf("%d",&N)!=1) return 0;
char line[1000];
int bid[maxn][maxn];
int type[maxb];
int B=0, sx=-1, sd=-1;
for(int r=0;r<N;r++){
scanf("%s",line);
int p=0, c=0, L=strlen(line);
while(p < L){
int num=0;
while(p<L && isdigit(line[p])) num = num*10 + (line[p++]-'0');
char ch = line[p++];
int t = (ch=='G')?1: (ch=='R')?2:0;
type[B]=t;
for(int k=0;k<num;k++) { bid[r][c++]=B; }
if(ch=='S') sx=B;
if(ch=='D') sd=B;
B++;
}
}
static unsigned char adj[maxb][maxb];
memset(adj,0,sizeof(adj));
for(int r=0;r<N;r++) for(int c=0;c<N;c++){
int a = bid[r][c];
if(r+1<N){
int b = bid[r+1][c];
if(a!=b){ adj[a][b]=adj[b][a]=1; }
}
if(c+1<N){
int b = bid[r][c+1];
if(a!=b){ adj[a][b]=adj[b][a]=1; }
}
}
if(sx<0 || sd<0){ printf("-1\n"); return 0; }
static int dist[maxb];
for(int i=0;i<B;i++) dist[i]=inf;
static int deq[2*maxb];
int left=maxb, right=maxb;
dist[sx]=0; deq[--left]=sx;
while(left<right){
int u = deq[left++];
if(u==sd) break;
for(int v=0; v<B; v++) if(adj[u][v]){
if(type[v]==2) continue;
int w = (type[v]==1)?1:0;
if(dist[u]+w < dist[v]){
dist[v] = dist[u]+w;
if(w==0) deq[--left]=v; else deq[right++]=v;
}
}
}
if(dist[sd]==inf) printf("-1\n"); else printf("%d", dist[sd]);
return 0;
}
