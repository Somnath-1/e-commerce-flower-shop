<?php
// No PHP needed unless you want to add dynamic content
?>
</div> <!-- /.content -->
</div> <!-- /.wrapper -->

<!-- Footer -->
<footer class="text-center py-3 mt-4" style="
    background: linear-gradient(90deg, #4caf50, #8bc34a);
    color: #fff;
    box-shadow: 0 -4px 10px rgba(0,0,0,0.1);
    position: relative;
">
    &copy; <?php echo date("Y"); ?> Flower Shop Admin. All Rights Reserved.
</footer>

<!-- Optional: Floating bubble/flower animations in footer -->
<script>
const footer = document.querySelector('footer');
for(let i=0;i<5;i++){
    const bubble = document.createElement('div');
    bubble.style.width = bubble.style.height = Math.random()*30 + 20 + 'px';
    bubble.style.background = 'rgba(255,105,180,0.2)';
    bubble.style.borderRadius = '50%';
    bubble.style.position = 'absolute';
    bubble.style.bottom = Math.random()*20 + 'px';
    bubble.style.left = Math.random()*footer.offsetWidth + 'px';
    bubble.style.animation = `floatBubble ${5+Math.random()*5}s infinite ease-in-out alternate`;
    footer.appendChild(bubble);
}

</script>
<style>
@keyframes floatBubble {
    0% { transform: translateY(0) scale(1);}
    50% { transform: translateY(-20px) scale(1.2);}
    100% { transform: translateY(0) scale(1);}
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
