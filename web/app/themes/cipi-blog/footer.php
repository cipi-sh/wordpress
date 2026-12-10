<?php

use function CipiBlog\Theme\stack;

$stack = stack();
$runtime = implode(' · ', array_map(fn(array $detail): string => $detail['value'], array_slice($stack['details'], 0, 3)));

?>
    </main>
    <footer class="border-t">
        <div class="mx-auto flex max-w-5xl flex-col gap-2 px-4 py-8 text-sm text-muted-foreground sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p>
                Served by <span class="font-medium text-foreground"><?php echo esc_html($stack['name']); ?></span>
                <span> · <?php echo esc_html($runtime); ?></span>
            </p>
            <p class="flex gap-4">
                <a href="<?php echo esc_url($stack['repository']); ?>" class="hover:text-foreground" target="_blank" rel="noreferrer">Source</a>
                <a href="https://cipi.sh" class="hover:text-foreground" target="_blank" rel="noreferrer">Deployed with Cipi</a>
            </p>
        </div>
    </footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
