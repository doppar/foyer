export default function PageHeader({ title, description }: { title: string; description: string }) {
    return (
        <div className="fy-heading">
            <div>
                <h1>{title}</h1>
                <p>{description}</p>
            </div>
        </div>
    );
}
