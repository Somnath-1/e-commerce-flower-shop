#include <stdio.h>
#include <stdlib.h>
#include <string.h>
#include <ctype.h>
#include <limits.h>

#define MAX_INST 20000
#define MAX_EDGES 1000000
#define MAX_LINE 2048

typedef struct {
int label;
int id;
} Pair;

int head[MAX_INST], to[MAX_EDGES], w[MAX_EDGES], nxt[MAX_EDGES], ec;
int node_label[MAX_INST];
int node_count = 0;

Pair pairs[MAX_INST];
int pair_count = 0;

void add_edge_dir(int u, int v, int cost) {
to[ec] = v;
w[ec] = cost;
nxt[ec] = head[u];
head[u] = ec++;
}

void add_edge(int u, int v, int cost) {
add_edge_dir(u, v, cost);
}

int cur_labels[4000];
int cur_inst[4000];
int cur_count = 0;

int get_or_create_instance_in_tree(int label) {
for (int i = 0; i < cur_count; ++i)
if (cur_labels[i] == label)
return cur_inst[i];

int id = node_count++;
node_label[id] = label;
cur_labels[cur_count] = label;
cur_inst[cur_count] = id;
cur_count++;

if (pair_count < MAX_INST) {
pairs[pair_count].label = label;
pairs[pair_count].id = id;
pair_count++;
}
return id;
}

int parse_ints(char *s, int nums[]) {
char *tok = strtok(s, " \t\r\n");
if (!tok)
return 0;
if (strcmp(tok, "break") == 0)
return -1;
int cnt = 0;
while (tok) {
if (strcmp(tok, "break") == 0)
return -1;
nums[cnt++] = atoi(tok);
tok = strtok(NULL, " \t\r\n");
}
return cnt;
}
int cmp_pair(const void *a, const void *b) {
const Pair *A = (const Pair *)a;
const Pair *B = (const Pair *)b;
if (A->label < B->label) return -1;
if (A->label > B->label) return 1;
return 0;
}

int dist_arr[MAX_INST];
int deq[8 * MAX_INST];

int main() {
int lines;
if (scanf("%d", &lines) != 1)
return 0;
getchar();

for (int i = 0; i < MAX_INST; ++i)
head[i] = -1;
for (int i = 0; i < MAX_INST; ++i)
node_label[i] = INT_MIN;

ec = 0;
node_count = 0;
pair_count = 0;
cur_count = 0;

char buf[MAX_LINE], copy[MAX_LINE];
for (int i = 0; i < lines; ++i) {
if (!fgets(buf, sizeof(buf), stdin))
buf[0] = '\0';
char *p = buf;
while (*p && isspace((unsigned char)*p))
p++;
if (*p == '\0') {
cur_count = 0;
continue;
}
char *nl = strchr(p, '\n');
if (nl)
*nl = '\0';
strncpy(copy, p, sizeof(copy) - 1);
copy[sizeof(copy) - 1] = '\0';

int nums[2000];
int parsed = parse_ints(copy, nums);
if (parsed == -1) {
cur_count = 0;
continue;
}
if (parsed == 0)
continue;

int base_label = nums[0];
int base_inst = get_or_create_instance_in_tree(base_label);
for (int j = 1; j < parsed; ++j) {
int other_label = nums[j];
int other_inst = get_or_create_instance_in_tree(other_label);
add_edge(base_inst, other_inst, 1);
add_edge(other_inst, base_inst, 0);
}
}

int src, dest;
if (scanf("%d %d", &src, &dest) != 2) {
printf("-1\n");
return 0;
}

if (pair_count > 0)
qsort(pairs, pair_count, sizeof(Pair), cmp_pair);

int idx = 0;
while (idx < pair_count) {
int j = idx + 1;
while (j < pair_count && pairs[j].label == pairs[idx].label)
j++;
int group_size = j - idx;
if (group_size > 1) {
int hub = node_count++;
node_label[hub] = INT_MIN;
for (int k = idx; k < j; ++k) {
int inst = pairs[k].id;
add_edge(inst, hub, 1);
add_edge(hub, inst, 0);
}
}
idx = j;
}

int start_ids[4000], s_cnt = 0, dest_ids[4000], d_cnt = 0;
for (int i = 0; i < node_count; ++i) {
if (node_label[i] == src)
start_ids[s_cnt++] = i;
if (node_label[i] == dest)
dest_ids[d_cnt++] = i;
}

if (s_cnt == 0 || d_cnt == 0) {
printf("-1\n");
return 0;
}

for (int i = 0; i < node_count; ++i)
dist_arr[i] = INT_MAX;

int left = 4 * MAX_INST, right = 4 * MAX_INST;
for (int i = 0; i < s_cnt; ++i) {
dist_arr[start_ids[i]] = 0;
deq[--left] = start_ids[i];
}

while (left < right) {
int u = deq[left++];
if (dist_arr[u] == INT_MAX)
continue;
for (int e = head[u]; e != -1; e = nxt[e]) {
int v = to[e];
int cost = w[e];
if (dist_arr[u] + cost < dist_arr[v]) {
dist_arr[v] = dist_arr[u] + cost;
if (cost == 0)
deq[--left] = v;
else
deq[right++] = v;
}
}
}

int ans = INT_MAX;
for (int i = 0; i < d_cnt; ++i)
if (dist_arr[dest_ids[i]] < ans)
ans = dist_arr[dest_ids[i]];

if (ans == INT_MAX)
printf("-1\n");
else
printf("%d", ans);

return 0;
}
