import Navbar from '@/components/navbar';

/**
 * Backwards-compatible header entry point.
 * The storefront uses one shared navigation component so pages never render
 * competing search, cart, and account headers.
 */
export default function HeaderSticky() {
    return <Navbar />;
}
