import Footer from '@/components/footer';
import Navbar from '@/components/navbar';

export default function AppLayout({ children }: { children: React.ReactNode }) {
    // Viewport / description / theme-color / OG / canonical are provided permanently by app.blade.php,
    // and the document title is managed per page via <Head> (app.tsx appends the brand suffix).
    // Rendering duplicate metas here only produces conflicting tags, so the layout stays lean.
    return (
        <>
            <Navbar />
            <div className="overflow-x-hidden pb-14 lg:pb-0">{children}</div>
            <Footer />
        </>
    );
}
