#include <stdio.h>
#include <stdlib.h>
#include <string.h>

#define MAX 30

int n,m;
char grid[30][30];
int l;
int Tx[30], Ty[30], Bx[30], By[30];
int Ttime[30];
char word[MAX+5];
int used[30][30];
int len;

int inGrid(int r, int c){
return(r>=0 && r<n && c>=0 && c<m);
}
int isForbidden(int r, int c, int t, int badClueMask){
for (int i=0; i<l; i++){
if ((badClueMask & (1<<i))==0){
if(Ttime[i]==t){
if(r+1>=Tx[i] && r+1<=Bx[i] && c+1>= Ty[i] && c+1<=By[i]){
return 1;
}
}
}
}
return 0;
}
int dr[4]= {1,-1,0,0};
int dc[4]={0,0,1,-1};

int dfs(int r, int c, int idx, int badMask){
if (grid[r][c] != word[idx]) return 0;
if (isForbidden(r,c,idx+1, badMask)) return 0;

if(idx == len-1) return 1;
used[r][c] =1;

for(int k=0; k<4; k++){
int nr=r+dr[k];
int nc=c+dc[k];

if(inGrid(nr,nc) && !used[nr][nc]){
if (dfs(nr,nc,idx+1,badMask)){
used[r][c]=0;
return 1;
}
}
}
used[r][c]=0;
return 0;
}

int canForm(int badMask){
for(int i=0; i<n; i++)
for (int j=0; j<m; j++)
used[i][j]=0;

for(int i=0; i<n; i++){
for(int j=0; j<m; j++){
if (grid[i][j]== word[0]){
if(!isForbidden(i,j,1,badMask)){
if(dfs(i,j,0,badMask)) return 1;
}
}
}
}
return 0;
}

int main(){
scanf("%d %d", &n, &m);

for (int i=0; i<n; i++)
for(int j=0; j<m; j++)
scanf(" %c", &grid[i][j]);

scanf("%d", &l);

for(int i=0; i<l; i++){
scanf("%d", &Ttime[i]);
scanf("%d %d %d %d", &Tx[i], &Ty[i], &Bx[i], &By[i]);
}
scanf("%s", word);
len= strlen(word);

if(!canForm((1<<l)-1)){
printf("Impossible");
return 0;
}
int best=99;
for(int mask=0; mask<(1<<l); mask++){
int badCount= __builtin_popcount(mask);
if(badCount>=best) continue;

if(canForm(mask)){
best=badCount;
}
}
if (best==0)
printf("All clues are correct");
else
printf("%d", best);
return 0;
}
