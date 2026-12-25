export interface Project {
    id: number;
    title: string;
    slug: string;
    category: string;
    description: string;
    technologies: string[];
    project_url: string | null;
    github_url: string | null;
    image_url: string | null;
    image_caption?: string | null;
    is_published: boolean;
    is_featured: boolean;
    updated_at: string;
}

export function safeLink(url: string | null) {
    if (!url || !/^https?:\/\//i.test(url)) return undefined;
    try {
        const parsed = new URL(url);
        return parsed.username || parsed.password ? undefined : parsed.href;
    } catch {
        return undefined;
    }
}
